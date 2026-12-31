<?php

namespace App\Livewire\Participant;

use App\Enums\ExamSessionStatus;
use App\Models\ExamAnswer;
use App\Models\ExamSession;
use App\Repositories\Contracts\ExamSessionRepositoryInterface;
use App\Services\ExamTimerService;
use App\Services\ScoringService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.exam')]
class ExamRoom extends Component
{
    public ExamSession $session;
    #[Locked]
    public int $currentSectionIndex = 0;
    public int $currentQuestionIndex = 0;
    #[Locked]
    public bool $showInstruction = true;
    public array $answers = [];
    public int $sessionRemainingSeconds = 0;
    public int $sectionRemainingSeconds = 0;
    public string $language = 'id';
    public string $lastSavedLabel = '';

    public function mount(string $uuid, ExamSessionRepositoryInterface $sessions, ExamTimerService $timer): void
    {
        $session = $sessions->findByUuid($uuid);
        abort_unless($session && $session->participant->user_id === auth()->id(), 403);

        if ($session->status->isTerminal()) {
            $this->redirectRoute('participant.dashboard');

            return;
        }

        if (! $session->started_at) {
            $this->redirectRoute('participant.exam.identity', $uuid);

            return;
        }

        $this->session = $session;
        $this->language = $session->language ?: app()->getLocale();
        $this->currentSectionIndex = (int) $session->current_section_index;

        // Resume saved answers (FR-31)
        foreach ($session->answers as $ans) {
            $this->answers[$ans->question_id] = (string) $ans->answer_value;
        }

        $this->syncTimers($timer);
        if ($this->sessionRemainingSeconds <= 0) {
            $this->forceSubmit(app(ScoringService::class), $timer, true);
        }
    }

    public function beginSection(ExamTimerService $timer): void
    {
        $section = $this->currentSection();
        if (! $section) {
            return;
        }

        $timestamps = $this->session->section_timestamps ?? [];
        if (! isset($timestamps[$section->id]['started_at'])) {
            $timestamps[$section->id]['started_at'] = now()->toIso8601String();
            $this->session->update(['section_timestamps' => $timestamps]);
        }

        $this->sectionRemainingSeconds = $timer->startSectionTimer($this->session, $section->id, (int) $section->duration_minutes);
        $this->showInstruction = false;
        $this->currentQuestionIndex = 0;
    }

    public function selectAnswer(int $questionId, string $value, ExamTimerService $timer): void
    {
        $section = $this->currentSection();
        if (! $section || $this->session->status->isTerminal() || ! $section->questions->contains('id', $questionId)) {
            return;
        }

        $this->answers[$questionId] = $value;

        // Cache immediately in Redis + persist in MySQL (FR-30, NFR-04)
        $timer->cacheAnswer($this->session->session_uuid, $questionId, $value);

        ExamAnswer::updateOrCreate(
            [
                'exam_session_id' => $this->session->id,
                'question_id' => $questionId,
            ],
            [
                'test_section_id' => $section->id,
                'answer_value' => $value,
                'answered_at' => now(),
            ]
        );

        $this->session->update(['last_heartbeat_at' => now()]);
        $this->lastSavedLabel = now()->format('H:i:s');
    }

    public function goToQuestion(int $index): void
    {
        $questions = $this->orderedQuestionsForCurrentSection();
        if ($index >= 0 && $index < $questions->count()) {
            $this->currentQuestionIndex = $index;
        }
    }

    public function nextQuestion(): void
    {
        $this->goToQuestion($this->currentQuestionIndex + 1);
    }

    public function prevQuestion(): void
    {
        $this->goToQuestion($this->currentQuestionIndex - 1);
    }

    public function completeSection(ScoringService $scoring, ExamTimerService $timer): void
    {
        $section = $this->currentSection();
        if ($section) {
            $timestamps = $this->session->section_timestamps ?? [];
            $startedAt = isset($timestamps[$section->id]['started_at'])
                ? \Illuminate\Support\Carbon::parse($timestamps[$section->id]['started_at'])
                : now();
            $timestamps[$section->id]['finished_at'] = now()->toIso8601String();
            $timestamps[$section->id]['duration_seconds'] = (int) $startedAt->diffInSeconds(now());
            $this->session->update(['section_timestamps' => $timestamps]);
        }

        $sections = $this->session->package->sections;
        if ($this->currentSectionIndex + 1 < $sections->count()) {
            $this->currentSectionIndex++;
            $this->session->update(['current_section_index' => $this->currentSectionIndex]);
            $this->currentQuestionIndex = 0;
            $this->showInstruction = true;
            $this->syncTimers($timer);
        } else {
            $this->forceSubmit($scoring, $timer, false);
        }
    }

    public function switchLanguage(string $lang): void
    {
        if (in_array($lang, ['id', 'en'], true) && $this->session->package->is_bilingual) {
            $this->language = $lang;
            $this->session->update(['language' => $lang]);
        }
    }

    public function tick(ScoringService $scoring, ExamTimerService $timer): void
    {
        $this->syncTimers($timer);

        if ($this->sessionRemainingSeconds <= 0) {
            $this->forceSubmit($scoring, $timer, true);

            return;
        }

        if (! $this->showInstruction && $this->sectionRemainingSeconds <= 0) {
            $this->completeSection($scoring, $timer);
        }
    }

    public function forceSubmit(ScoringService $scoring, ExamTimerService $timer, bool $expired = false)
    {
        if ($this->session->status->isTerminal()) {
            return redirect()->route('participant.dashboard');
        }

        $this->session->update([
            'status' => $expired ? ExamSessionStatus::TIME_EXPIRED : ExamSessionStatus::SUBMITTED,
            'finished_at' => now(),
        ]);

        $scoring->scoreSession($this->session->fresh());
        $timer->clearSession($this->session->session_uuid);

        return redirect()->route('participant.dashboard')
            ->with('success', $expired
                ? 'Waktu ujian telah habis. Seluruh jawaban Anda tersimpan dan sedang ditinjau psikolog.'
                : 'Terima kasih! Tes Anda selesai dan masuk antrean tinjauan psikolog penanggung jawab.');
    }

    private function syncTimers(ExamTimerService $timer): void
    {
        $this->sessionRemainingSeconds = $timer->getSessionRemainingSeconds($this->session);
        $section = $this->currentSection();
        if ($section) {
            $this->sectionRemainingSeconds = $timer->getSectionRemainingSeconds(
                $this->session,
                $section->id,
                (int) $section->duration_minutes
            );
        }
    }

    private function currentSection()
    {
        return $this->session->package->sections->values()->get($this->currentSectionIndex);
    }

    private function orderedQuestionsForCurrentSection()
    {
        $section = $this->currentSection();
        if (! $section) {
            return collect();
        }

        $order = $this->session->question_order_map[$section->id] ?? [];
        $questions = $section->questions->keyBy('id');

        if (! empty($order)) {
            $sorted = collect();
            foreach ($order as $qid) {
                if ($questions->has($qid)) {
                    $sorted->push($questions->get($qid));
                }
            }
            if ($sorted->isNotEmpty()) {
                return $sorted;
            }
        }

        return $section->questions->values();
    }

    public function render()
    {
        $sections = $this->session->package->sections->values();
        $section = $this->currentSection();
        $questions = $this->orderedQuestionsForCurrentSection();
        $currentQuestion = $questions->get($this->currentQuestionIndex);

        $totalQuestions = $sections->sum(fn ($s) => $s->questions->count());
        $answeredCount = count($this->answers);
        $progressPct = $totalQuestions > 0 ? (int) round(($answeredCount / $totalQuestions) * 100) : 0;

        return view('livewire.participant.exam-room', [
            'sections' => $sections,
            'section' => $section,
            'questions' => $questions,
            'currentQuestion' => $currentQuestion,
            'totalQuestions' => $totalQuestions,
            'answeredCount' => $answeredCount,
            'progressPct' => $progressPct,
            'snapshotInterval' => (int) config('psikonusa.proctoring.snapshot_interval_seconds', 45),
        ]);
    }
}

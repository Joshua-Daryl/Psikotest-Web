<?php

namespace App\Livewire\Psychologist;

use App\Enums\ResultStatus;
use App\Models\TestResult;
use App\Repositories\Contracts\TestResultRepositoryInterface;
use App\Services\DocumentService;
use App\Services\ScoringService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ResultReviewPage extends Component
{
    public TestResult $result;
    public string $final_recommendation = 'recommended';
    public string $interpretation_id = '';
    public string $interpretation_en = '';
    public string $recommendation_notes_id = '';
    public string $recommendation_notes_en = '';
    public string $change_reason = '';
    public bool $needs_review_flag = false;
    public string $document_type = '';
    public string $message = '';

    public function mount(TestResult $result, TestResultRepositoryInterface $results): void
    {
        $loaded = $results->findById($result->id);
        abort_unless($loaded !== null, 404);
        $this->result = $loaded;
        $this->final_recommendation = $loaded->final_recommendation ?: ($loaded->auto_recommendation ?: 'recommended');
        $this->interpretation_id = (string) ($loaded->interpretation_id ?: $loaded->auto_summary_id);
        $this->interpretation_en = (string) ($loaded->interpretation_en ?: $loaded->auto_summary_en);
        $this->recommendation_notes_id = (string) ($loaded->recommendation_notes_id ?? '');
        $this->recommendation_notes_en = (string) ($loaded->recommendation_notes_en ?? '');
        $this->needs_review_flag = (bool) $loaded->needs_review_flag;
        $this->document_type = $loaded->session->package->is_bilingual
            ? 'full_report_bilingual'
            : $loaded->participant->category->defaultDocumentType();
    }

    public function approveAndIssue(ScoringService $scoring, DocumentService $documents): void
    {
        $this->validate([
            'final_recommendation' => 'required|in:recommended,recommended_with_notes,not_recommended',
            'interpretation_id' => 'required|string|min:20',
        ]);

        $updated = $scoring->savePsychologistReview(
            $this->result,
            auth()->user(),
            [
                'final_recommendation' => $this->final_recommendation,
                'interpretation_id' => $this->interpretation_id,
                'interpretation_en' => $this->interpretation_en ?: null,
                'recommendation_notes_id' => $this->recommendation_notes_id ?: null,
                'recommendation_notes_en' => $this->recommendation_notes_en ?: null,
                'needs_review_flag' => false,
                'change_reason' => $this->change_reason ?: 'Disetujui dan ditandatangani oleh psikolog.',
            ],
            ResultStatus::APPROVED
        );

        $doc = $documents->issueDocument($updated, auth()->user(), $this->document_type);
        $this->result = app(TestResultRepositoryInterface::class)->findById($this->result->id);
        $this->message = "Hasil disetujui & dokumen resmi {$doc->document_number} berhasil diterbitkan!";
    }

    public function markNeedsRevision(ScoringService $scoring): void
    {
        $this->validate(['change_reason' => 'required|string|min:5']);

        $scoring->savePsychologistReview(
            $this->result,
            auth()->user(),
            [
                'final_recommendation' => $this->final_recommendation,
                'interpretation_id' => $this->interpretation_id,
                'interpretation_en' => $this->interpretation_en,
                'needs_review_flag' => true,
                'change_reason' => $this->change_reason,
            ],
            ResultStatus::NEEDS_REVISION
        );

        $this->result = app(TestResultRepositoryInterface::class)->findById($this->result->id);
        $this->message = 'Hasil ditandai Perlu Tinjauan Ulang.';
    }

    public function rejectResult(ScoringService $scoring): void
    {
        $this->validate(['change_reason' => 'required|string|min:5']);

        $scoring->savePsychologistReview(
            $this->result,
            auth()->user(),
            [
                'final_recommendation' => 'not_recommended',
                'interpretation_id' => $this->interpretation_id,
                'change_reason' => $this->change_reason,
            ],
            ResultStatus::REJECTED
        );

        $this->result = app(TestResultRepositoryInterface::class)->findById($this->result->id);
        $this->message = 'Hasil ditolak / direkomendasikan tes ulang.';
    }

    public function render()
    {
        return view('livewire.psychologist.result-review-page');
    }
}

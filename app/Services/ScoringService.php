<?php

namespace App\Services;

use App\Enums\ExamSessionStatus;
use App\Enums\QuestionType;
use App\Enums\ResultStatus;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\ResultRevision;
use App\Models\TestResult;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ScoringService
{
    public function __construct(
        private readonly AuditService $audit,
    ) {}

    public function scoreSession(ExamSession $session): TestResult
    {
        return DB::transaction(function () use ($session) {
            $session->loadMissing(['package.sections.questions', 'package.sections.norms', 'answers', 'participant']);
            $answersByQuestion = $session->answers->keyBy('question_id');

            $rawScores = [];
            $standardScores = [];
            $weightedSum = 0.0;
            $totalWeight = 0.0;
            $summaryLinesId = [];
            $summaryLinesEn = [];

            foreach ($session->package->sections as $section) {
                $sectionRaw = 0.0;
                $sectionMax = 0.0;

                foreach ($section->questions as $question) {
                    $answer = $answersByQuestion->get($question->id);
                    $earned = 0.0;

                    if ($answer) {
                        $earned = $this->calculateQuestionScore($question, (string) $answer->answer_value);
                        $answer->update(['earned_score' => $earned]);
                    }

                    $sectionRaw += $earned;
                    $sectionMax += $this->maxQuestionScore($question);
                }

                // T-Score conversion: T = 50 + 10 * ((raw - mean) / sd), clamped [20, 80]
                $sd = max(0.5, (float) $section->norm_sd);
                $mean = (float) $section->norm_mean;
                $tScore = round(min(80, max(20, 50 + 10 * (($sectionRaw - $mean) / $sd))), 2);
                $percentile = $this->approximatePercentile($tScore);

                $norm = $section->norms
                    ->first(fn ($n) => $tScore >= (float) $n->min_standard_score && $tScore <= (float) $n->max_standard_score);

                $rawScores[$section->dimension_key] = [
                    'section_code' => $section->code,
                    'title_id' => $section->title_id,
                    'title_en' => $section->title_en,
                    'raw' => round($sectionRaw, 2),
                    'max' => round($sectionMax, 2),
                ];

                $standardScores[$section->dimension_key] = [
                    'section_code' => $section->code,
                    'title_id' => $section->title_id,
                    'title_en' => $section->title_en,
                    't_score' => $tScore,
                    'percentile' => $percentile,
                    'category_code' => $norm?->category_code ?? 'average',
                    'label_id' => $norm?->label_id ?? 'Baik / Memenuhi',
                    'label_en' => $norm?->label_en ?? 'Good / Satisfactory',
                    'template_id' => $norm?->interpretation_template_id,
                    'template_en' => $norm?->interpretation_template_en,
                ];

                $weight = max(0.1, (float) $section->weight);
                $weightedSum += $tScore * $weight;
                $totalWeight += $weight;

                if ($norm) {
                    $summaryLinesId[] = "• {$section->title_id} ({$norm->label_id}, T={$tScore}): {$norm->interpretation_template_id}";
                    $summaryLinesEn[] = "• {$section->title_en} ({$norm->label_en}, T={$tScore}): {$norm->interpretation_template_en}";
                }
            }

            $overallScore = $totalWeight > 0 ? round($weightedSum / $totalWeight, 2) : 50.0;
            $hasRiskDimension = collect($standardScores)->contains(fn ($d) => ($d['category_code'] ?? '') === 'risk');
            $hasHighViolations = (int) $session->violation_count >= (int) config('psikonusa.proctoring.max_violations', 5);

            $autoRecommendation = match (true) {
                $overallScore < 42 || $hasRiskDimension => 'recommended_with_notes',
                $overallScore >= 45 && ! $hasHighViolations => 'recommended',
                default => 'recommended_with_notes',
            };

            if ($overallScore < 35) {
                $autoRecommendation = 'not_recommended';
            }

            $result = TestResult::updateOrCreate(
                ['exam_session_id' => $session->id],
                [
                    'participant_id' => $session->participant_id,
                    'psychologist_id' => $session->participant->assigned_psychologist_id,
                    'status' => ResultStatus::PENDING_REVIEW,
                    'raw_scores' => $rawScores,
                    'standard_scores' => $standardScores,
                    'overall_score' => $overallScore,
                    'auto_recommendation' => $autoRecommendation,
                    'auto_summary_id' => implode("\n", $summaryLinesId),
                    'auto_summary_en' => implode("\n", $summaryLinesEn),
                    'needs_review_flag' => $hasHighViolations || $hasRiskDimension,
                ]
            );

            $session->update(['status' => ExamSessionStatus::SCORED]);

            $this->audit->log(
                'result.auto_scored',
                $result,
                "Skoring otomatis selesai untuk sesi {$session->session_uuid} (Skor Gabungan T={$overallScore})."
            );

            return $result;
        });
    }

    public function savePsychologistReview(TestResult $result, User $psychologist, array $data, ResultStatus $targetStatus): TestResult
    {
        return DB::transaction(function () use ($result, $psychologist, $data, $targetStatus) {
            $previousSnapshot = $result->only([
                'status',
                'final_recommendation',
                'interpretation_id',
                'interpretation_en',
                'recommendation_notes_id',
                'recommendation_notes_en',
                'needs_review_flag',
            ]);

            $nextVersion = ((int) $result->version) + 1;

            $result->update([
                'psychologist_id' => $psychologist->id,
                'status' => $targetStatus,
                'final_recommendation' => $data['final_recommendation'] ?? $result->auto_recommendation,
                'interpretation_id' => $data['interpretation_id'] ?? $result->interpretation_id,
                'interpretation_en' => $data['interpretation_en'] ?? $result->interpretation_en,
                'recommendation_notes_id' => $data['recommendation_notes_id'] ?? $result->recommendation_notes_id,
                'recommendation_notes_en' => $data['recommendation_notes_en'] ?? $result->recommendation_notes_en,
                'needs_review_flag' => (bool) ($data['needs_review_flag'] ?? ($targetStatus === ResultStatus::NEEDS_REVISION)),
                'version' => $nextVersion,
                'reviewed_at' => now(),
                'approved_at' => $targetStatus === ResultStatus::APPROVED ? now() : $result->approved_at,
            ]);

            $newSnapshot = $result->fresh()->only(array_keys($previousSnapshot));

            ResultRevision::create([
                'test_result_id' => $result->id,
                'changed_by' => $psychologist->id,
                'version' => $nextVersion,
                'previous_snapshot' => $previousSnapshot,
                'new_snapshot' => $newSnapshot,
                'change_reason' => $data['change_reason'] ?? "Status diperbarui menjadi {$targetStatus->value}",
            ]);

            $this->audit->log(
                'result.reviewed',
                $result,
                "Psikolog {$psychologist->name} memperbarui hasil #{$result->id} menjadi {$targetStatus->label()}."
            );

            return $result->fresh();
        });
    }

    private function calculateQuestionScore(Question $question, string $answerValue): float
    {
        $weight = (float) $question->score_weight;

        if ($question->type === QuestionType::LIKERT) {
            $numeric = (int) $answerValue;
            if ($numeric < 1 || $numeric > 5) {
                return 0.0;
            }
            $value = $question->is_reverse_scored ? (6 - $numeric) : $numeric;

            return round($value * $weight, 2);
        }

        if (in_array($question->type, [QuestionType::MULTIPLE_CHOICE, QuestionType::TRUE_FALSE], true)) {
            if (! empty($question->correct_answer)) {
                return strcasecmp(trim($answerValue), trim($question->correct_answer)) === 0 ? $weight : 0.0;
            }

            $matched = collect($question->options_json ?? [])->firstWhere('key', $answerValue);

            return $matched ? round(((float) ($matched['score'] ?? 0)) * $weight, 2) : 0.0;
        }

        return trim($answerValue) !== '' ? $weight : 0.0;
    }

    private function maxQuestionScore(Question $question): float
    {
        $weight = (float) $question->score_weight;

        return match ($question->type) {
            QuestionType::LIKERT => 5.0 * $weight,
            default => $weight,
        };
    }

    private function approximatePercentile(float $tScore): int
    {
        $z = ($tScore - 50) / 10;
        // Logistic approximation of normal CDF
        $cdf = 1 / (1 + exp(-1.702 * $z));

        return (int) min(99, max(1, round($cdf * 100)));
    }
}

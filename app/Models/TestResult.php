<?php

namespace App\Models;

use App\Enums\ResultStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_session_id',
        'participant_id',
        'psychologist_id',
        'status',
        'raw_scores',
        'standard_scores',
        'overall_score',
        'auto_recommendation',
        'auto_summary_id',
        'auto_summary_en',
        'final_recommendation',
        'interpretation_id',
        'interpretation_en',
        'recommendation_notes_id',
        'recommendation_notes_en',
        'needs_review_flag',
        'version',
        'reviewed_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ResultStatus::class,
            'raw_scores' => 'array',
            'standard_scores' => 'array',
            'overall_score' => 'decimal:2',
            'needs_review_flag' => 'boolean',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class, 'exam_session_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function psychologist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'psychologist_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ResultRevision::class)->orderByDesc('version');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class)->orderByDesc('issued_at');
    }

    public function recommendationLabel(string $locale = 'id'): string
    {
        $key = $this->final_recommendation ?: $this->auto_recommendation;

        return match ($key) {
            'recommended' => $locale === 'en' ? 'Recommended / Psychologically Fit' : 'Direkomendasikan / Memenuhi Syarat Psikologis',
            'recommended_with_notes' => $locale === 'en' ? 'Recommended with Development Notes' : 'Direkomendasikan dengan Catatan Pengembangan',
            'not_recommended' => $locale === 'en' ? 'Not Recommended / Further Assessment Required' : 'Belum Direkomendasikan / Perlu Asesmen Lanjutan',
            default => $locale === 'en' ? 'Pending Psychologist Review' : 'Menunggu Tinjauan Psikolog',
        };
    }
}

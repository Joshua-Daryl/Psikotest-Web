<?php

namespace App\Models;

use App\Enums\ExamSessionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExamSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_uuid',
        'order_id',
        'participant_id',
        'test_package_id',
        'proctor_id',
        'status',
        'language',
        'scheduled_at',
        'started_at',
        'expires_at',
        'finished_at',
        'current_section_index',
        'question_order_map',
        'section_timestamps',
        'entry_selfie_path',
        'face_match_score',
        'identity_matched',
        'violation_count',
        'snapshot_count',
        'last_heartbeat_at',
        'client_ip',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'status' => ExamSessionStatus::class,
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'finished_at' => 'datetime',
            'last_heartbeat_at' => 'datetime',
            'question_order_map' => 'array',
            'section_timestamps' => 'array',
            'face_match_score' => 'decimal:2',
            'identity_matched' => 'boolean',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TestPackage::class, 'test_package_id');
    }

    public function proctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proctor_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(ProctoringSnapshot::class)->orderByDesc('captured_at');
    }

    public function proctoringLogs(): HasMany
    {
        return $this->hasMany(ProctoringLog::class)->orderByDesc('occurred_at');
    }

    public function result(): HasOne
    {
        return $this->hasOne(TestResult::class);
    }

    public function getRemainingSecondsAttribute(): int
    {
        if (! $this->expires_at) {
            return (int) ($this->package?->duration_minutes ?? 60) * 60;
        }

        return max(0, (int) now()->diffInSeconds($this->expires_at, false));
    }
}

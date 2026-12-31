<?php

namespace App\Models;

use App\Enums\ParticipantCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Participant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'partner_id',
        'assigned_psychologist_id',
        'nik_encrypted',
        'nik_hash',
        'passport_encrypted',
        'full_name_ktp',
        'date_of_birth',
        'gender',
        'last_education',
        'category',
        'destination_country',
        'program_type',
        'domicile_city',
        'address',
        'ktp_photo_path',
        'selfie_photo_path',
        'identity_verified_at',
        'identity_verification_note',
        'profile_locked',
        'pdp_consent_at',
        'pdp_consent_ip',
        'pdp_consent_version',
    ];

    protected $hidden = [
        'nik_encrypted',
        'nik_hash',
        'passport_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'nik_encrypted' => 'encrypted',
            'passport_encrypted' => 'encrypted',
            'date_of_birth' => 'date',
            'category' => ParticipantCategory::class,
            'identity_verified_at' => 'datetime',
            'pdp_consent_at' => 'datetime',
            'profile_locked' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function assignedPsychologist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_psychologist_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function examSessions(): HasMany
    {
        return $this->hasMany(ExamSession::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(TestResult::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function getMaskedNikAttribute(): string
    {
        $nik = (string) $this->nik_encrypted;
        if (strlen($nik) < 8) {
            return '****';
        }

        return substr($nik, 0, 4).str_repeat('*', max(4, strlen($nik) - 8)).substr($nik, -4);
    }

    public function getMaskedPassportAttribute(): ?string
    {
        $passport = (string) $this->passport_encrypted;
        if ($passport === '') {
            return null;
        }
        if (strlen($passport) <= 4) {
            return '****';
        }

        return substr($passport, 0, 2).str_repeat('*', strlen($passport) - 4).substr($passport, -2);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    public function hasIdentityDocuments(): bool
    {
        return ! empty($this->ktp_photo_path) && ! empty($this->selfie_photo_path);
    }
}

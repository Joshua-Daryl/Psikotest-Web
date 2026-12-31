<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_number',
        'verification_code',
        'test_result_id',
        'participant_id',
        'signed_by',
        'document_type',
        'language',
        'status',
        'pdf_path',
        'sha256_hash',
        'issued_at',
        'valid_until',
        'download_count',
        'replaces_document_id',
        'revoked_by',
        'revoked_at',
        'revocation_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => DocumentStatus::class,
            'issued_at' => 'datetime',
            'valid_until' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(TestResult::class, 'test_result_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function signer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signed_by');
    }

    public function revoker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    public function replacedDocument(): BelongsTo
    {
        return $this->belongsTo(self::class, 'replaces_document_id');
    }

    public function verificationLogs(): HasMany
    {
        return $this->hasMany(DocumentVerificationLog::class)->orderByDesc('verified_at');
    }

    public function getVerificationUrlAttribute(): string
    {
        return route('documents.verify', ['code' => $this->verification_code]);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->document_type) {
            'certificate_id' => 'Surat Keterangan Psikologi Resmi (ID)',
            'full_report_id' => 'Laporan Asesmen Psikologi Lengkap (ID)',
            'full_report_en' => 'Psychological Assessment Report (EN)',
            'full_report_bilingual' => 'Laporan Asesmen Bilingual (ID/EN)',
            default => 'Dokumen Psikologi Resmi',
        };
    }
}

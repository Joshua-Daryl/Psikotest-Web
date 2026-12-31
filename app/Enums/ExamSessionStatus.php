<?php

namespace App\Enums;

enum ExamSessionStatus: string
{
    case SCHEDULED = 'scheduled';
    case IDENTITY_PENDING = 'identity_pending';
    case IN_PROGRESS = 'in_progress';
    case PAUSED = 'paused';
    case SUBMITTED = 'submitted';
    case TIME_EXPIRED = 'time_expired';
    case FLAGGED = 'flagged';
    case SCORED = 'scored';

    public function label(): string
    {
        return match ($this) {
            self::SCHEDULED => 'Terjadwal',
            self::IDENTITY_PENDING => 'Menunggu Verifikasi Wajah',
            self::IN_PROGRESS => 'Sedang Berlangsung',
            self::PAUSED => 'Dijeda (Koneksi)',
            self::SUBMITTED => 'Selesai Dikerjakan',
            self::TIME_EXPIRED => 'Waktu Habis',
            self::FLAGGED => 'Perlu Tinjauan Proctor',
            self::SCORED => 'Sudah Diskoring',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::SUBMITTED, self::TIME_EXPIRED, self::SCORED], true);
    }
}

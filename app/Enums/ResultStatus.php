<?php

namespace App\Enums;

enum ResultStatus: string
{
    case PENDING_REVIEW = 'pending_review';
    case NEEDS_REVISION = 'needs_revision';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PENDING_REVIEW => 'Menunggu Interpretasi',
            self::NEEDS_REVISION => 'Perlu Tinjauan Ulang',
            self::APPROVED => 'Disetujui & Ditandatangani',
            self::REJECTED => 'Ditolak / Tes Ulang',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::APPROVED => 'emerald',
            self::PENDING_REVIEW => 'amber',
            self::NEEDS_REVISION => 'sky',
            self::REJECTED => 'rose',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::APPROVED => 'bg-emerald-50 text-emerald-700',
            self::PENDING_REVIEW => 'bg-amber-50 text-amber-700',
            self::NEEDS_REVISION => 'bg-sky-50 text-sky-700',
            self::REJECTED => 'bg-rose-50 text-rose-700',
        };
    }
}

<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case EXPIRED = 'expired';
    case FAILED = 'failed';
    case REFUND_REQUESTED = 'refund_requested';
    case REFUNDED = 'refunded';
    case CANCELLED = 'cancelled';
    case CREDIT_TERM = 'credit_term';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Pembayaran',
            self::PAID => 'Lunas',
            self::EXPIRED => 'Kedaluwarsa',
            self::FAILED => 'Gagal',
            self::REFUND_REQUESTED => 'Pengajuan Refund',
            self::REFUNDED => 'Refund Selesai',
            self::CANCELLED => 'Dibatalkan',
            self::CREDIT_TERM => 'Termin Mitra',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PAID => 'emerald',
            self::CREDIT_TERM => 'sky',
            self::PENDING, self::REFUND_REQUESTED => 'amber',
            self::EXPIRED, self::CANCELLED => 'slate',
            self::FAILED, self::REFUNDED => 'rose',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PAID => 'bg-emerald-50 text-emerald-700',
            self::CREDIT_TERM => 'bg-sky-50 text-sky-700',
            self::PENDING, self::REFUND_REQUESTED => 'bg-amber-50 text-amber-700',
            self::EXPIRED, self::CANCELLED => 'bg-slate-50 text-slate-700',
            self::FAILED, self::REFUNDED => 'bg-rose-50 text-rose-700',
        };
    }

    public function canStartExam(): bool
    {
        return in_array($this, [self::PAID, self::CREDIT_TERM], true);
    }
}

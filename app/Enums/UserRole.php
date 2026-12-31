<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case PSYCHOLOGIST = 'psychologist';
    case FINANCE = 'finance';
    case PARTNER = 'partner';
    case PARTICIPANT = 'participant';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN => 'Admin Lembaga',
            self::PSYCHOLOGIST => 'Psikolog',
            self::FINANCE => 'Staf Keuangan',
            self::PARTNER => 'Mitra P3MI / Agen',
            self::PARTICIPANT => 'Peserta',
        };
    }

    public function requiresTwoFactor(): bool
    {
        return in_array($this, [self::SUPER_ADMIN, self::ADMIN, self::PSYCHOLOGIST, self::FINANCE], true);
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::SUPER_ADMIN, self::ADMIN => 'admin.dashboard',
            self::PSYCHOLOGIST => 'psychologist.dashboard',
            self::FINANCE => 'admin.payments',
            self::PARTNER => 'partner.dashboard',
            self::PARTICIPANT => 'participant.dashboard',
        };
    }
}

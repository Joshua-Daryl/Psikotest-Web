<?php

namespace App\Enums;

enum DocumentStatus: string
{
    case DRAFT = 'draft';
    case ISSUED = 'issued';
    case REVOKED = 'revoked';
    case REISSUED = 'reissued';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draf',
            self::ISSUED => 'Aktif / Sah',
            self::REVOKED => 'Dibatalkan',
            self::REISSUED => 'Diterbitkan Ulang',
        };
    }

    public function isValid(): bool
    {
        return in_array($this, [self::ISSUED, self::REISSUED], true);
    }
}

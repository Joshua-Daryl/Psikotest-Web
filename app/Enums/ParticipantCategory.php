<?php

namespace App\Enums;

enum ParticipantCategory: string
{
    case CPMI = 'cpmi';
    case STUDENT = 'student';
    case PROFESSIONAL = 'professional';

    public function label(string $locale = 'id'): string
    {
        return match ($this) {
            self::CPMI => $locale === 'en' ? 'Migrant Worker (CPMI/PMI)' : 'CPMI / PMI',
            self::STUDENT => $locale === 'en' ? 'International Student' : 'Pelajar / Mahasiswa',
            self::PROFESSIONAL => $locale === 'en' ? 'Global Professional' : 'Profesional',
        };
    }

    public function defaultDocumentType(): string
    {
        return match ($this) {
            self::CPMI => 'certificate_id',
            self::STUDENT, self::PROFESSIONAL => 'full_report_bilingual',
        };
    }
}

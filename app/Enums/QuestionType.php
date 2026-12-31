<?php

namespace App\Enums;

enum QuestionType: string
{
    case MULTIPLE_CHOICE = 'multiple_choice';
    case LIKERT = 'likert';
    case TRUE_FALSE = 'true_false';
    case SHORT_TEXT = 'short_text';

    public function label(): string
    {
        return match ($this) {
            self::MULTIPLE_CHOICE => 'Pilihan Ganda',
            self::LIKERT => 'Skala Likert (1-5)',
            self::TRUE_FALSE => 'Benar / Salah',
            self::SHORT_TEXT => 'Isian Singkat',
        };
    }
}

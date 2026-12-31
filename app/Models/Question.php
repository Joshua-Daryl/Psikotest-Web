<?php

namespace App\Models;

use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'test_section_id',
        'type',
        'prompt_id',
        'prompt_en',
        'image_path',
        'options_json',
        'correct_answer',
        'is_reverse_scored',
        'score_weight',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => QuestionType::class,
            'options_json' => 'array',
            'is_reverse_scored' => 'boolean',
            'is_active' => 'boolean',
            'score_weight' => 'decimal:2',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(TestSection::class, 'test_section_id');
    }

    public function localizedPrompt(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        if ($locale === 'en' && ! empty($this->prompt_en)) {
            return $this->prompt_en;
        }

        return $this->prompt_id;
    }
}

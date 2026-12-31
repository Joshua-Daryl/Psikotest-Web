<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_package_id',
        'code',
        'title_id',
        'title_en',
        'instruction_id',
        'instruction_en',
        'instruction_image_path',
        'dimension_key',
        'scoring_method',
        'duration_minutes',
        'randomize_questions',
        'norm_mean',
        'norm_sd',
        'weight',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'randomize_questions' => 'boolean',
            'is_active' => 'boolean',
            'norm_mean' => 'decimal:2',
            'norm_sd' => 'decimal:2',
            'weight' => 'decimal:2',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TestPackage::class, 'test_package_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function allQuestions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort_order');
    }

    public function norms(): HasMany
    {
        return $this->hasMany(ScoringNorm::class)->orderBy('min_standard_score');
    }

    public function localizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? $this->title_en : $this->title_id;
    }

    public function localizedInstruction(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? $this->instruction_en : $this->instruction_id;
    }
}

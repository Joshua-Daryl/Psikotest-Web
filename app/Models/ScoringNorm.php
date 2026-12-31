<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScoringNorm extends Model
{
    protected $fillable = [
        'test_section_id',
        'label_id',
        'label_en',
        'min_standard_score',
        'max_standard_score',
        'category_code',
        'interpretation_template_id',
        'interpretation_template_en',
    ];

    protected function casts(): array
    {
        return [
            'min_standard_score' => 'decimal:2',
            'max_standard_score' => 'decimal:2',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(TestSection::class, 'test_section_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PsychologistProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_title_name',
        'sipp_number',
        'str_number',
        'himpsi_member_id',
        'specialization',
        'signature_path',
        'license_valid_until',
        'is_available',
        'max_daily_reviews',
    ];

    protected function casts(): array
    {
        return [
            'license_valid_until' => 'date',
            'is_available' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

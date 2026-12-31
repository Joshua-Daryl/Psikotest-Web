<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResultRevision extends Model
{
    protected $fillable = [
        'test_result_id',
        'changed_by',
        'version',
        'previous_snapshot',
        'new_snapshot',
        'change_reason',
    ];

    protected function casts(): array
    {
        return [
            'previous_snapshot' => 'array',
            'new_snapshot' => 'array',
        ];
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(TestResult::class, 'test_result_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

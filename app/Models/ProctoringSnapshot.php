<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProctoringSnapshot extends Model
{
    protected $fillable = [
        'exam_session_id',
        'image_path',
        'detected_faces',
        'is_flagged',
        'captured_at',
    ];

    protected function casts(): array
    {
        return [
            'is_flagged' => 'boolean',
            'captured_at' => 'datetime',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class, 'exam_session_id');
    }
}

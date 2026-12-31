<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerInvoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'partner_id',
        'participant_count',
        'total_amount_idr',
        'status',
        'due_date',
        'paid_at',
        'payment_reference',
    ];

    protected function casts(): array
    {
        return [
            'total_amount_idr' => 'decimal:2',
            'due_date' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}

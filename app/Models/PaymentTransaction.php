<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'order_id',
        'gateway',
        'event_type',
        'external_transaction_id',
        'status',
        'gross_amount',
        'payload',
        'signature_valid',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'payload' => 'array',
            'signature_valid' => 'boolean',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

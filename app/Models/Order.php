<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_code',
        'participant_id',
        'test_package_id',
        'partner_id',
        'currency',
        'exchange_rate',
        'amount_idr',
        'amount_charged',
        'status',
        'payment_gateway',
        'payment_method',
        'gateway_reference',
        'payment_url',
        'terms_accepted',
        'terms_accepted_at',
        'scheduled_at',
        'start_immediately',
        'paid_at',
        'expires_at',
        'due_date',
        'invoice_number',
        'invoice_pdf_path',
        'refund_reason',
        'refund_amount',
        'refunded_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'exchange_rate' => 'decimal:4',
            'amount_idr' => 'decimal:2',
            'amount_charged' => 'decimal:2',
            'refund_amount' => 'decimal:2',
            'terms_accepted' => 'boolean',
            'start_immediately' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'due_date' => 'datetime',
            'refunded_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TestPackage::class, 'test_package_id');
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function examSession(): HasOne
    {
        return $this->hasOne(ExamSession::class);
    }

    public function isPaidOrAuthorized(): bool
    {
        return $this->status->canStartExam();
    }

    public function getFormattedAmountAttribute(): string
    {
        $symbol = config("psikonusa.currencies.{$this->currency}.symbol", 'Rp');
        if ($this->currency === 'IDR') {
            return 'Rp '.number_format((float) $this->amount_idr, 0, ',', '.');
        }

        return $symbol.' '.number_format((float) $this->amount_charged, 2, '.', ',');
    }
}

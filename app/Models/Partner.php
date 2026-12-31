<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partner extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'organization_name',
        'license_number',
        'contact_person',
        'email',
        'whatsapp',
        'address',
        'quota_total',
        'quota_used',
        'allow_credit_term',
        'payment_term_days',
        'credit_limit',
        'outstanding_balance',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'allow_credit_term' => 'boolean',
            'is_active' => 'boolean',
            'credit_limit' => 'decimal:2',
            'outstanding_balance' => 'decimal:2',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(PartnerInvoice::class);
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, (int) $this->quota_total - (int) $this->quota_used);
    }

    public function getAvailableCreditAttribute(): float
    {
        return max(0, (float) $this->credit_limit - (float) $this->outstanding_balance);
    }
}

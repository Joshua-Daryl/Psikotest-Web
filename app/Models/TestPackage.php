<?php

namespace App\Models;

use App\Enums\ParticipantCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'slug',
        'name_id',
        'name_en',
        'target_category',
        'description_id',
        'description_en',
        'documents_included_id',
        'documents_included_en',
        'price_idr',
        'duration_minutes',
        'is_bilingual',
        'requires_live_proctor',
        'sla_hours',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'target_category' => ParticipantCategory::class,
            'documents_included_id' => 'array',
            'documents_included_en' => 'array',
            'price_idr' => 'decimal:2',
            'is_bilingual' => 'boolean',
            'requires_live_proctor' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(TestSection::class)->orderBy('sort_order');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? $this->name_en : $this->name_id;
    }

    public function localizedDescription(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? $this->description_en : $this->description_id;
    }

    public function localizedDocuments(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? ($this->documents_included_en ?? []) : ($this->documents_included_id ?? []);
    }

    public function priceInCurrency(string $currency = 'IDR'): array
    {
        $currencies = config('psikonusa.currencies');
        $meta = $currencies[$currency] ?? $currencies['IDR'];
        $rate = max(1, (float) $meta['rate']);
        $converted = $currency === 'IDR' ? (float) $this->price_idr : round((float) $this->price_idr / $rate, 2);

        return [
            'currency' => array_key_exists($currency, $currencies) ? $currency : 'IDR',
            'symbol' => $meta['symbol'],
            'rate' => $rate,
            'amount' => $converted,
            'formatted' => $currency === 'IDR'
                ? 'Rp '.number_format($converted, 0, ',', '.')
                : $meta['symbol'].' '.number_format($converted, 2, '.', ','),
        ];
    }
}

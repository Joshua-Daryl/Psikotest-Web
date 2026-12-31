<?php

return [
    'institution' => [
        'name' => env('INSTITUTION_NAME', 'Lembaga Psikologi Nusantara Internasional'),
        'short_name' => env('INSTITUTION_SHORT_NAME', 'PsikoNusa'),
        'license' => env('INSTITUTION_LICENSE', 'SK KEMENKUMHAM AHU-0012345.AH.01.07.TAHUN 2025 • Terdaftar HIMPSI'),
        'address' => env('INSTITUTION_ADDRESS', 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan 12190, Indonesia'),
        'phone' => env('INSTITUTION_PHONE', '+62 21 5550 1234'),
        'email' => env('INSTITUTION_EMAIL', 'layanan@psikonusa.id'),
        'website' => env('INSTITUTION_WEBSITE', 'https://psikonusa.id'),
    ],

    'documents' => [
        'prefix' => env('DEFAULT_CERTIFICATE_PREFIX', 'PKN/PSI'),
        'sla_hours' => (int) env('DOCUMENT_SLA_HOURS', 6),
        'validity_months' => (int) env('DOCUMENT_VALIDITY_MONTHS', 6),
    ],

    'currencies' => [
        'IDR' => ['symbol' => 'Rp', 'label' => 'Indonesian Rupiah (IDR)', 'rate' => 1],
        'USD' => ['symbol' => '$', 'label' => 'US Dollar (USD)', 'rate' => (float) env('PAYMENT_CURRENCY_USD_RATE', 16200)],
        'SGD' => ['symbol' => 'S$', 'label' => 'Singapore Dollar (SGD)', 'rate' => (float) env('PAYMENT_CURRENCY_SGD_RATE', 12100)],
        'MYR' => ['symbol' => 'RM', 'label' => 'Malaysian Ringgit (MYR)', 'rate' => (float) env('PAYMENT_CURRENCY_MYR_RATE', 3650)],
        'JPY' => ['symbol' => '¥', 'label' => 'Japanese Yen (JPY)', 'rate' => (float) env('PAYMENT_CURRENCY_JPY_RATE', 108)],
        'KRW' => ['symbol' => '₩', 'label' => 'South Korean Won (KRW)', 'rate' => (float) env('PAYMENT_CURRENCY_KRW_RATE', 12)],
        'TWD' => ['symbol' => 'NT$', 'label' => 'New Taiwan Dollar (TWD)', 'rate' => (float) env('PAYMENT_CURRENCY_TWD_RATE', 505)],
    ],

    'proctoring' => [
        'snapshot_interval_seconds' => (int) env('PROCTOR_SNAPSHOT_INTERVAL_SECONDS', 45),
        'max_violations' => (int) env('PROCTOR_MAX_VIOLATIONS', 5),
        'warning_threshold' => 2,
    ],

    'otp' => [
        'ttl_minutes' => (int) env('OTP_TTL_MINUTES', 10),
        'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 5),
        'resend_cooldown_seconds' => 60,
    ],

    'privacy' => [
        'retention_days' => (int) env('DATA_RETENTION_DAYS', 365),
        'law_reference' => 'UU PDP No. 27 Tahun 2022',
    ],

    'destination_countries' => [
        'Taiwan',
        'Jepang',
        'Korea Selatan',
        'Hong Kong',
        'Singapura',
        'Malaysia',
        'Arab Saudi',
        'Uni Emirat Arab',
        'Qatar',
        'Jerman',
        'Belanda',
        'Inggris (UK)',
        'Australia',
        'Amerika Serikat',
        'Kanada',
        'Lainnya',
    ],

    'storage_disk' => env('PRIVATE_STORAGE_DISK', 'local'),
];

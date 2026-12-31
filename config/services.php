<?php

return [
    'payment' => [
        'gateway' => env('PAYMENT_GATEWAY', 'midtrans'),
        'midtrans' => [
            'server_key' => env('MIDTRANS_SERVER_KEY'),
            'client_key' => env('MIDTRANS_CLIENT_KEY'),
            'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
            'is_sanitized' => (bool) env('MIDTRANS_IS_SANITIZED', true),
            'is_3ds' => (bool) env('MIDTRANS_IS_3DS', true),
        ],
        'xendit' => [
            'secret_key' => env('XENDIT_SECRET_KEY'),
            'webhook_token' => env('XENDIT_WEBHOOK_TOKEN'),
            'is_production' => (bool) env('XENDIT_IS_PRODUCTION', false),
        ],
        'paypal' => [
            'mode' => env('PAYPAL_MODE', 'sandbox'),
            'client_id' => env('PAYPAL_CLIENT_ID'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET'),
            'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
        ],
    ],
    'whatsapp' => [
        'driver' => env('WHATSAPP_DRIVER', 'log'),
        'fonnte' => [
            'token' => env('FONNTE_TOKEN'),
            'base_url' => env('FONNTE_BASE_URL', 'https://api.fonnte.com'),
        ],
        'cloud_api' => [
            'token' => env('WHATSAPP_CLOUD_TOKEN'),
            'phone_number_id' => env('WHATSAPP_CLOUD_PHONE_NUMBER_ID'),
            'version' => env('WHATSAPP_CLOUD_VERSION', 'v21.0'),
        ],
        'support_number' => env('WHATSAPP_SUPPORT_NUMBER', '6281234567890'),
    ],
];

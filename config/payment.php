<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Payment Providers Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for mobile money payment providers in Africa
    | Each provider needs API credentials and endpoints
    |
    */

    'providers' => [
        'moov' => [
            'enabled' => env('MOOV_ENABLED', true),
            'api_key' => env('MOOV_API_KEY'),
            'api_secret' => env('MOOV_API_SECRET'),
            'base_url' => env('MOOV_BASE_URL', 'https://api.moov.africa/v1'),
            'auth_url' => env('MOOV_AUTH_URL', 'https://api.moov.africa/oauth/token'),
            'webhook_url' => env('MOOV_WEBHOOK_URL'),
            'callback_url' => env('APP_URL') . '/api/payment/callback/moov',
            'currency' => 'XAF',
            'country' => 'CI', // Côte d'Ivoire
            'timeout' => 30, // seconds
        ],

        'mtn' => [
            'enabled' => env('MTN_ENABLED', true),
            'api_key' => env('MTN_API_KEY'),
            'api_secret' => env('MTN_API_SECRET'),
            'base_url' => env('MTN_BASE_URL', 'https://api.mtn.com/v1'),
            'auth_url' => env('MTN_AUTH_URL', 'https://api.mtn.com/oauth/token'),
            'webhook_url' => env('MTN_WEBHOOK_URL'),
            'callback_url' => env('APP_URL') . '/api/payment/callback/mtn',
            'currency' => 'XAF',
            'country' => 'CI', // Côte d'Ivoire
            'timeout' => 30,
        ],

        'celtiis' => [
            'enabled' => env('CELTIIS_ENABLED', true),
            'api_key' => env('CELTIIS_API_KEY'),
            'api_secret' => env('CELTIIS_API_SECRET'),
            'base_url' => env('CELTIIS_BASE_URL', 'https://api.celtiis.africa/v1'),
            'auth_url' => env('CELTIIS_AUTH_URL', 'https://api.celtiis.africa/oauth/token'),
            'webhook_url' => env('CELTIIS_WEBHOOK_URL'),
            'callback_url' => env('APP_URL') . '/api/payment/callback/celtiis',
            'currency' => 'XAF',
            'country' => 'CI', // Côte d'Ivoire
            'timeout' => 30,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Settings
    |--------------------------------------------------------------------------
    */

    'settings' => [
        'default_currency' => 'XAF',
        'min_amount' => 100, // Minimum payment amount in cents (1 XAF)
        'max_amount' => 500000, // Maximum payment amount in cents (5000 XAF)
        'timeout_check' => 300, // Payment status check timeout in seconds (5 minutes)
        'retry_attempts' => 3,
        'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Sandbox Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, payments will use sandbox/test endpoints
    |
    */

    'sandbox' => env('PAYMENT_SANDBOX', true),

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    */

    'logging' => [
        'enabled' => env('PAYMENT_LOGGING', true),
        'channel' => env('PAYMENT_LOG_CHANNEL', 'payment'),
        'level' => env('PAYMENT_LOG_LEVEL', 'info'),
    ],
];

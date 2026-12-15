<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'fingerprint' => [
        // Base URL for the fingerprint bridge/API (e.g. local Python service)
        'base_url' => env('FINGERPRINT_API_URL', 'http://127.0.0.1:8001'),
        // Public JSON feed used as a fallback log source (leave empty to disable)
        'json_url' => env('FINGERPRINT_JSON_URL', ''),
        // Direct ZKTeco device connection (used by device test endpoint)
        'device_ip' => env('FINGERPRINT_DEVICE_IP', '127.0.0.1'),
        'device_port' => (int) env('FINGERPRINT_DEVICE_PORT', 4370),
    ],

];

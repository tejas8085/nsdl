<?php

return [

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatsapp' => [
        'url'   => env('WHATSAPP_API_URL'),
        'token' => env('WHATSAPP_API_TOKEN'),
    ],

'leegality' => [
    'base_url'   => env('LEEGALITY_API_BASE', 'https://sandbox.leegality.com/api'),
    'auth_token' => env('LEEGALITY_AUTH_TOKEN'),
    'profile_id' => env('LEEGALITY_PROFILE_ID'),
    'sandbox'    => env('LEEGALITY_SANDBOX', true),
    'mac_salt'   => env('LEEGALITY_MAC_SALT'),
],

'nsdl' => [
    'base_url' => env('NSDL_BASE_URL'),
    'intent_url' => env('NSDL_INTENT_URL'),
],

];

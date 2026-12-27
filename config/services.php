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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'siapkerja' => [
        'client_id'     => env('SIAPKERJA_CLIENT_ID'),
        'client_secret' => env('SIAPKERJA_CLIENT_SECRET'),
        'redirect'      => env('SIAPKERJA_REDIRECT_URI'),
        'register_url'  => env('SIAPKERJA_REGISTER_URL', 'https://account.kemnaker.go.id/register'),
        'super_admin_emails' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('SIAPKERJA_SUPER_ADMIN_EMAILS', ''))
        ))),
    ],

    'bps' => [
        'api_key'  => env('BPS_API_KEY'),
        'base_url' => rtrim((string) env('BPS_API_BASE_URL', 'https://webapi.bps.go.id/v1/api'), '/'),
        'timeout'  => (int) env('BPS_API_TIMEOUT', 30),
    ],

];

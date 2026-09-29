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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URI'),
    ],

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],

    // IndexNow (Bing, Yandex, Seznam, Naver) - `php artisan indexnow:submit`.
    // The key is PUBLIC by design: engines verify it by fetching
    // {site}/{key}.txt, which lives in public/. Change both together.
    'indexnow' => [
        'key'      => env('INDEXNOW_KEY', 'bb8e86fdc4964b099d46865207a09678'),
        'site'     => env('INDEXNOW_SITE', 'https://purlstudios.com'),
        'endpoint' => 'https://api.indexnow.org/indexnow',
    ],


    // Google Analytics 4 measurement ID (G-XXXXXXXXXX). Empty = no tracking tag.
    'ga4' => [
        'id' => env('GA4_MEASUREMENT_ID', 'G-C1TVEQN6QQ'),
    ],
];

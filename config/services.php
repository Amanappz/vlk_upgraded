<?php

return [

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URL', '/auth/google/callback'),
    ],

    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('FACEBOOK_REDIRECT_URL', '/auth/facebook/callback'),
    ],

    'youtube' => [
        'api_key' => env('YOUTUBE_API_KEY'),
    ],

    'classlink' => [
        'client_id' => env('CLASSLINK_CLIENT_ID'),
        'client_secret' => env('CLASSLINK_CLIENT_SECRET'),
        'redirect' => env('CLASSLINK_REDIRECT_URI'),
    ],

    'classlink_roster' => [
        'client_id' => env('CLASSLINK_ROSTER_CLIENT_ID'),
        'client_secret' => env('CLASSLINK_ROSTER_CLIENT_SECRET'),
        'token_url' => 'https://auth.classlink.com/oauth2/token',
        'api_url' => 'https://nodeapi.classlink.com/v2/oneroster/my',
    ],

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
    ],

];

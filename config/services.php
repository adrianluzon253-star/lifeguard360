<?php

return [

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'firebase' => [
        'database_url' => env('FIREBASE_DATABASE_URL', 'https://lifeguard-cefd9-default-rtdb.asia-southeast1.firebasedatabase.app'),
        'api_key'      => env('FIREBASE_API_KEY', 'AIzaSyCk9_Lc6Osz3Xs1WhYKzF3CfUpTImn1704'),
    ],

];

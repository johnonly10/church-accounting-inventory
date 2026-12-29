<?php

// Live signals to the browser. Without Reverb use "log", and the pages check for news themselves
return [
    // Reverb without its keys would stop every page, so then it is "log" too
    'default' => env('BROADCAST_CONNECTION') === 'reverb' && !(env('REVERB_APP_KEY') && env('REVERB_APP_SECRET') && env('REVERB_APP_ID'))
        ? 'log'
        : env('BROADCAST_CONNECTION', 'log'),

    'connections' => [
        'reverb' => [
            'driver' => 'reverb',
            'key' => env('REVERB_APP_KEY'),
            'secret' => env('REVERB_APP_SECRET'),
            'app_id' => env('REVERB_APP_ID'),
            // Where PHP reaches Reverb. On one server this can be 127.0.0.1, without leaving the machine
            'options' => [
                'host' => env('REVERB_BACKEND_HOST', env('REVERB_HOST')),
                'port' => env('REVERB_BACKEND_PORT', env('REVERB_PORT', 443)),
                'scheme' => $scheme = env('REVERB_BACKEND_SCHEME', env('REVERB_SCHEME', 'https')),
                'useTLS' => $scheme === 'https',
            ],
            // Never wait long for a Reverb that is down
            'client_options' => ['connect_timeout' => 2, 'timeout' => 4],
            // Where browsers reach Reverb. The key is public, the secret never leaves the server
            'browser' => [
                'host' => env('REVERB_HOST'),
                'port' => (int) env('REVERB_PORT', 443),
                'scheme' => env('REVERB_SCHEME', 'https'),
            ],
        ],

        'log' => ['driver' => 'log'],
        'null' => ['driver' => 'null'],
    ],
];

<?php

return [
    'client_id' => env('PAYPAL_CLIENT_ID', 'AZD7g4b8l-YOUR_SANDBOX_CLIENT_ID'),
    'secret' => env('PAYPAL_SECRET', 'EGn4k-YOUR_SANDBOX_SECRET'),
    'settings' => [
        'mode' => env('PAYPAL_MODE', 'sandbox'),
        'http.ConnectionTimeOut' => 30,
        'log.LogEnabled' => true,
        'log.FileName' => storage_path('logs/paypal.log'),
        'log.LogLevel' => 'DEBUG',
    ],
];

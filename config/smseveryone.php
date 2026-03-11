<?php

return [
    'api_key' => env('SMSEVERYONE_API_KEY', ''),
    'base_url' => env('SMSEVERYONE_BASE_URL', 'https://smseveryone.com/api'),
    'default_originator' => env('SMSEVERYONE_DEFAULT_ORIGINATOR', ''),
    'timeout' => [
        'connect' => env('SMSEVERYONE_CONNECT_TIMEOUT', 10),
        'request' => env('SMSEVERYONE_REQUEST_TIMEOUT', 30),
    ],
];

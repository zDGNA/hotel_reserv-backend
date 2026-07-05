<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS)
    |--------------------------------------------------------------------------
    |
    | Untuk development: allowed_origins = ['*'] memudahkan testing dari
    | device fisik, emulator, maupun Postman.
    |
    | Untuk production: ganti '*' dengan domain spesifik, contoh:
    |   'allowed_origins' => ['https://yourdomain.com'],
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];

<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Restrict API access to requests coming from your web app only.
    | Configure the allowed origins via FRONTEND_ORIGINS (comma-separated)
    | or it will fall back to APP_URL.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    // Accept a comma-separated env variable like:
    // FRONTEND_ORIGINS=https://proof-of-coffee.com,https://www.proof-of-coffee.com
    'allowed_origins' => array_filter(array_map('trim', explode(',', env('FRONTEND_ORIGINS', env('APP_URL', ''))))),

    'allowed_origins_patterns' => [],

    // Allow common headers; you can narrow this if needed
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Enable if you use cookies/session on API calls from the same site
    'supports_credentials' => true,
];

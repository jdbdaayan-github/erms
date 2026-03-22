<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    // 1. Dito mo ilalagay kung anong routes ang pwedeng i-access ng labas
    'paths' => ['api/*', 'login', 'logout', 'sanctum/csrf-cookie'],

    // 2. Anong HTTP methods ang pwede (GET, POST, etc.)
    'allowed_methods' => ['*'],

    // 3. IMPORTANT: Dito mo ilalagay ang URL ng Vue app mo
    'allowed_origins' => [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ],

    'allowed_origins_patterns' => [],

    // 4. Anong headers ang pwedeng ipadala ng Vue (e.g., Authorization)
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // 5. Gawing TRUE ito kung gagamit ka ng Cookies o Sanctum sessions
    'supports_credentials' => true,

];
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) — Talentia
    |--------------------------------------------------------------------------
    |
    | Le frontend Next.js (origine distincte) doit pouvoir appeler l'API et
    | les routes d'auth/cookies Sanctum AVEC les cookies (credentials).
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout', 'register'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        env('FRONTEND_URL', 'http://localhost:3000'),
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Indispensable pour l'envoi des cookies httpOnly de session.
    'supports_credentials' => true,

];

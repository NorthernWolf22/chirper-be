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

    //Specifies which Laravel routes receive CORS headers.
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    //Allows HTTP methods such as GET, POST, PUT, PATCH and DELETE.
    'allowed_methods' => ['*'],

    //Allows requests from your Next.js development server.
    'allowed_origins' => ['http://localhost:3000'],

    //No additional origin patterns are required.
    'allowed_origins_patterns' => [],

    //Allows request headers, including authentication and CSRF headers.
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    //Allows cookies and credentials to be included in cross-origin requests.
    'supports_credentials' => true,

];

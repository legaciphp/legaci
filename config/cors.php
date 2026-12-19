<?php

return [

    // Origins whose browsers may call the API, such as
    // "https://app.example.com" or "https://*.example.com" for subdomains.
    // Empty turns CORS off; a frontend behind a proxy, as in the Nuxt kit,
    // doesn't need it.
    'origins' => array_filter(explode(',', (string) env('CORS_ORIGINS', ''))),

    'methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'],

    // Request headers browsers may send; ['*'] allows any.
    'headers' => ['Accept', 'Authorization', 'Content-Type'],

    // Response headers browsers may read besides the simple ones.
    'exposed_headers' => ['Retry-After', 'RateLimit-Limit', 'RateLimit-Remaining', 'RateLimit-Reset'],

    // Whether browsers may send cookies. Bearer tokens don't need it.
    'credentials' => false,

    // Seconds a browser may reuse a preflight answer.
    'max_age' => 600,

];

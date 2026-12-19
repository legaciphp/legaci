<?php

return [

    'name' => env('APP_NAME', 'Legaci'),

    'env' => env('APP_ENV', 'production'),

    'debug' => (bool) env('APP_DEBUG', false),

    'url' => env('APP_URL', 'http://localhost'),

    'timezone' => env('APP_TIMEZONE', 'UTC'),

    // JSON field names for input and output classes: 'snake' turns
    // $deliverOn into deliver_on; null keeps property names as declared.
    'field_case' => 'snake',

    // API versions, oldest first. With none, routes aren't versioned; with
    // ['v1', 'v2'], every route is served under /v1 and /v2, and #[Since]
    // and #[Until] limit a route to some. A version may set the dates it was
    // deprecated and goes away: 'v1' => ['deprecated' => '2027-01-01', 'sunset' => '2027-07-01'].
    'versions' => [],

];

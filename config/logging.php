<?php

return [

    // A file, or a stream such as "php://stderr" for containers.
    'path' => env('LOG_PATH', storage_path('logs/legaci.log')),

    // "line" for people, "json" for log collectors.
    'format' => env('LOG_FORMAT', 'line'),

    // The lowest level kept: debug, info, notice, warning, error, critical, alert, or emergency.
    'level' => env('LOG_LEVEL', 'debug'),

    // Log one info entry per request, with its status, duration, route, and user.
    'requests' => (bool) env('LOG_REQUESTS', false),

];

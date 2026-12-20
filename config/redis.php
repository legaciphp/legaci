<?php

return [

    // The Redis server the cache and queue use when CACHE_STORE or
    // QUEUE_CONNECTION is "redis": redis://:password@host:6379/0, or
    // rediss:// for TLS. Needs the phpredis extension.
    'url' => env('REDIS_URL', 'redis://127.0.0.1:6379'),

    // Starts every key, so apps sharing one Redis keep apart.
    'prefix' => env('REDIS_PREFIX', 'legaci:'),

];

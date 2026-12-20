<?php

return [

    // "database" and "redis" are shared by every worker and server, and rate
    // limits count in them; "array" lives in one PHP process, which suits tests.
    'store' => env('CACHE_STORE', 'database'),

    // The table the database store uses.
    'table' => 'cache_entries',

];

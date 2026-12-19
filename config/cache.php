<?php

return [

    // "database" is shared by every worker and server, and rate limits count
    // in it; "array" lives in one PHP process, which suits tests.
    'store' => env('CACHE_STORE', 'database'),

    // The table the database store uses.
    'table' => 'cache_entries',

];

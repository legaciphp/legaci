<?php

return [

    // "database" keeps jobs in a table that every server's workers share,
    // "redis" keeps them in Redis (see config/redis.php), and "sync" runs
    // each job at once, inside the request. Failed jobs go to failed_table.
    'connection' => env('QUEUE_CONNECTION', 'database'),

    'table' => 'jobs',
    'failed_table' => 'failed_jobs',

    // A claimed job whose worker hasn't finished it after this many seconds
    // is taken to have died, and runs again. Keep jobs shorter than this.
    'retry_after' => 90,

];

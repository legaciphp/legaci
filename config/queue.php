<?php

return [

    // "database" keeps jobs in a table that every server's workers share;
    // "sync" runs each job at once, inside the request.
    'connection' => env('QUEUE_CONNECTION', 'database'),

    'table' => 'jobs',
    'failed_table' => 'failed_jobs',

    // A claimed job whose worker hasn't finished it after this many seconds
    // is taken to have died, and runs again. Keep jobs shorter than this.
    'retry_after' => 90,

];

<?php

return [

    // sqlite, mysql, or pgsql.
    'driver' => env('DB_DRIVER', 'sqlite'),

    // For SQLite, the file path; `php legaci migrate` creates it.
    'database' => env('DB_DATABASE', storage_path('database.sqlite')),

    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT'),
    'username' => env('DB_USERNAME'),
    'password' => env('DB_PASSWORD'),

    // SQLite only: WAL lets readers run while a request writes, and the
    // busy timeout makes writers wait for each other instead of failing.
    'pragmas' => [
        'journal_mode' => 'wal',
        'synchronous' => 'normal',
        'busy_timeout' => 5000,
        'foreign_keys' => 'on',
    ],

];

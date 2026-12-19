<?php

return [

    // Where email goes: "log://default" writes it to the log, "array://default"
    // keeps it for tests, and anything Symfony Mailer takes sends it, such as
    // "smtp://user:pass@smtp.example.com:587".
    'dsn' => env('MAIL_DSN', 'log://default'),

    // The sender of emails that don't set one.
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Legaci'),
    ],

];

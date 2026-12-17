<?php

return [

    // How the auth middleware checks bearer tokens: 'database' for tokens
    // issued by `php legaci token:create` and stored as hashes, 'jwt' for
    // JSON Web Tokens signed with the secret below, or a class implementing
    // Legaci\Auth\TokenVerifier.
    'tokens' => env('AUTH_TOKENS', 'database'),

    'jwt' => [
        'secret' => env('JWT_SECRET'),
        // HS256, HS384, or HS512. Tokens signed any other way are rejected.
        'algorithm' => 'HS256',
        // Seconds a token from `token:create` stays valid.
        'ttl' => 3600,
        // Seconds of clock difference to allow when checking exp and nbf.
        'leeway' => 0,
    ],

    // The class $auth->user() loads the authenticated user's row into,
    // from this table.
    'user' => Accounts\Users\User::class,

    'table' => 'users',

];

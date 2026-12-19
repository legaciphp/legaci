<?php

namespace Accounts\Sessions;

use Accounts\Users\User;
use Legaci\Auth\Jwt;
use Legaci\Auth\Tokens;
use Legaci\Auth\TokenVerifier;
use Legaci\Database\Connection;
use Legaci\Http\RateLimit;
use Legaci\Http\Request;
use Legaci\Routing\Attributes\Post;

final class SessionController
{
    public function __construct(private Connection $db)
    {
    }

    /**
     * Sign in with an email and password, and get a bearer token, of the
     * kind config('auth.tokens') picks.
     *
     * Ten tries a minute per IP address slows down password guessing.
     */
    #[Post('/auth/login', name: 'auth.login', errors: [401])]
    #[RateLimit(10, per: 'minute')]
    public function login(LoginInput $input): Session
    {
        $row = $this->db->selectOne('select id, password from users where email = ?', [$input->email]);

        // Check a hash even for an unknown email, so the response time
        // doesn't reveal which emails have accounts.
        $valid = password_verify($input->password, $row['password'] ?? '$2y$10$'.str_repeat('a', 53));

        if (! $valid || $row === null) {
            abort(401, 'The email or password is wrong.');
        }

        $token = config('auth.tokens', 'database') === 'jwt'
            ? app(Jwt::class)->issue($row['id'])
            : app(Tokens::class)->issue($row['id'], 'login');

        return new Session($token, $this->db->fetchOne(User::class, 'select * from users where id = ?', [$row['id']]));
    }

    /**
     * Revoke the bearer token this request was sent with. A JWT can't be
     * revoked; it stays valid until it expires.
     */
    #[Post('/auth/logout', name: 'auth.logout', middleware: 'auth')]
    public function logout(Request $request, TokenVerifier $verifier): void
    {
        if ($verifier instanceof Tokens) {
            $verifier->revoke(trim(substr((string) $request->headers->get('Authorization'), 7)));
        }
    }
}

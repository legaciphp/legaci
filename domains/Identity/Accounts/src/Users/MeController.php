<?php

namespace Accounts\Users;

use Legaci\Auth\Auth;
use Legaci\Routing\Attributes\Get;

final class MeController
{
    /**
     * The user the bearer token belongs to.
     */
    #[Get('/me', name: 'users.me', middleware: 'auth')]
    public function __invoke(Auth $auth): User
    {
        return $auth->user();
    }
}

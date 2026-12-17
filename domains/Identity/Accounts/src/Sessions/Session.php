<?php

namespace Accounts\Sessions;

use Accounts\Users\User;

/**
 * A signed-in user and the bearer token to send with their requests.
 */
final class Session
{
    public function __construct(
        public string $token,
        public User $user,
    ) {
    }
}

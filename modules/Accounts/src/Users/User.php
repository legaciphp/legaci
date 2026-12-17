<?php

namespace Accounts\Users;

use DateTimeImmutable;

/**
 * A user, read from the users table and returned as JSON.
 */
final class User
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public DateTimeImmutable $createdAt,
    ) {
    }
}

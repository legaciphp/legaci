<?php

namespace Accounts\Tests\Factories;

use Legaci\Testing\Factory;

/**
 * Inserts users for tests: $this->factory(UserFactory::class)->create().
 * Each signs in with the password in PASSWORD.
 */
final class UserFactory extends Factory
{
    public const PASSWORD = 'password';

    protected string $table = 'users';

    /** Hashed once per test run, since hashing is slow on purpose. */
    private static ?string $hash = null;

    protected function definition(int $n): array
    {
        return [
            'name' => "User $n",
            'email' => "user$n@example.com",
            'password' => self::$hash ??= password_hash(self::PASSWORD, PASSWORD_DEFAULT),
        ];
    }
}

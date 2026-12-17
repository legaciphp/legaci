<?php

namespace Accounts\Console\Commands;

use Legaci\Console\Command;
use Legaci\Database\Connection;

/**
 * Creates a user to try the API with, once; running it again reuses that
 * user. Each run gives it a new random password and prints it.
 */
class DemoUserCommand extends Command
{
    public const EMAIL = 'demo@example.com';

    protected string $signature = 'accounts:demo-user';

    protected string $description = 'Create a demo user to try the API with, and give it a new password';

    public function handle(): int
    {
        $db = $this->app->make(Connection::class);
        $password = bin2hex(random_bytes(8));
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $id = $db->scalar('select id from users where email = ?', [self::EMAIL]);

        if ($id === null) {
            $id = $db->insert('users', ['name' => 'Demo User', 'email' => self::EMAIL, 'password' => $hash]);
        } else {
            $db->execute('update users set password = ? where id = ?', [$hash, $id]);
        }

        $this->info("Demo user {$id} is ".self::EMAIL.", with password {$password}");
        $this->line('Sign in with POST /auth/login, or issue a token with: php legaci token:create '.$id);

        return self::SUCCESS;
    }
}

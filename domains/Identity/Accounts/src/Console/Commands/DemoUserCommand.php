<?php

namespace Accounts\Console\Commands;

use Legaci\Console\Command;
use Legaci\Database\Connection;

/**
 * Creates a user to try the API with, once; running it again reuses that user.
 */
class DemoUserCommand extends Command
{
    public const EMAIL = 'demo@example.com';

    protected string $signature = 'accounts:demo-user';

    protected string $description = 'Create a demo user to try the API with';

    public function handle(): int
    {
        $db = $this->app->make(Connection::class);

        $id = $db->scalar('select id from users where email = ?', [self::EMAIL])
            ?? $db->insert('users', ['name' => 'Demo User', 'email' => self::EMAIL]);

        $this->info("Demo user {$id} is ".self::EMAIL.'.');
        $this->line("Issue a token for it with: php legaci token:create {$id}");

        return self::SUCCESS;
    }
}

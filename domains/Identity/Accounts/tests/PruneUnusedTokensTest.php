<?php

namespace Accounts\Tests;

use Accounts\Tests\Factories\UserFactory;
use Accounts\Tokens\PruneUnusedTokens;
use Legaci\Database\Connection;
use Legaci\Schedule\Schedule;
use Tests\TestCase;

class PruneUnusedTokensTest extends TestCase
{
    public function test_it_deletes_only_tokens_unused_for_90_days(): void
    {
        $user = $this->factory(UserFactory::class)->create();
        $db = $this->app()->make(Connection::class);
        $daysAgo = fn (int $days) => gmdate('Y-m-d H:i:s', time() - $days * 86400);

        foreach ([
            'used recently' => [$daysAgo(200), $daysAgo(1)],
            'used long ago' => [$daysAgo(200), $daysAgo(91)],
            'new, never used' => [$daysAgo(10), null],
            'old, never used' => [$daysAgo(91), null],
        ] as $name => [$created, $used]) {
            $db->insert('api_tokens', ['user_id' => $user['id'], 'name' => $name, 'hash' => hash('sha256', $name), 'created_at' => $created, 'last_used_at' => $used]);
        }

        $this->app()->call([new PruneUnusedTokens(), '__invoke']);

        $this->assertSame(['new, never used', 'used recently'], array_column($db->select('select name from api_tokens order by name'), 'name'));
    }

    public function test_it_runs_every_night(): void
    {
        $tasks = $this->app()->make(Schedule::class)->tasks();

        $this->assertSame('0 4 * * *', $tasks[PruneUnusedTokens::class]->expression);
    }
}

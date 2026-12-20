<?php

namespace Accounts\Tokens;

use Legaci\Database\Connection;
use Legaci\Schedule\Scheduled;

/**
 * Deletes API tokens nobody has used for 90 days, every night, so a token
 * from a forgotten script or a lost laptop stops working on its own.
 * Listed in AccountsModule's $schedule; `php legaci schedule:list` shows it.
 */
#[Scheduled(every: 'day', at: '04:00')]
final class PruneUnusedTokens
{
    public const DAYS = 90;

    public function __invoke(Connection $db): void
    {
        $cutoff = gmdate('Y-m-d H:i:s', time() - self::DAYS * 86400);

        // A token never used counts from when it was issued.
        $db->execute('delete from api_tokens where coalesce(last_used_at, created_at) < ?', [$cutoff]);
    }
}

<?php

namespace Accounts;

use Legaci\Modules\Module;

/**
 * Users and their API tokens. Other modules may use classes in Contracts\
 * after listing this module in $dependsOn, and listen to classes in Events\.
 */
final class AccountsModule extends Module
{
    /** URI prefix for this module's routes; empty serves GET /me at the root. */
    protected string $prefix = '';

    /** Modules whose Contracts this one uses. */
    protected array $dependsOn = [];

    /** Events from any module, to invokable listener classes. */
    protected array $listen = [];

    /** Invokable #[Scheduled] tasks, run by `php legaci schedule:run`. */
    protected array $schedule = [Tokens\PruneUnusedTokens::class];

    public function register(): void
    {
        //
    }
}

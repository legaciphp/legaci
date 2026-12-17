<?php

namespace Domains\Identity;

use Legaci\Modules\Domain;

/**
 * Who uses the API: the Accounts module. A domain groups related modules
 * and may set a prefix, host, and middleware for all of them. Modules in
 * another domain may depend on these modules only when their domain lists
 * IdentityDomain::class in $dependsOn.
 */
final class IdentityDomain extends Domain
{
    /** URI prefix for every module in the domain. */
    protected string $prefix = '';

    /** Domains whose modules this domain's modules may depend on. */
    protected array $dependsOn = [];
}

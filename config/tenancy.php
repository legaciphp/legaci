<?php

return [

    // Tables whose rows belong to one tenant each, by their tenant_id.
    // The query builder scopes every query on them to the request's
    // tenant. Empty turns tenancy off.
    'tables' => [],

    // How the "tenant" middleware finds the request's tenant:
    // "header" (the header below), "subdomain" (of the domain below),
    // "path" (the route's {tenant} parameter), or "claim" (the JWT's
    // "tenant" claim).
    'identify' => env('TENANCY_IDENTIFY', 'header'),

    'header' => 'X-Tenant',

    'domain' => env('TENANCY_DOMAIN'),

    // The tenants table, the column requests name a tenant by, and the
    // column on each tenant's table that names its tenant.
    'table' => 'tenants',
    'key' => 'slug',
    'column' => 'tenant_id',

    // Where a user's membership of a tenant is kept. By default a user
    // belongs to the tenant in their own row's tenant_id; point this at
    // a table such as memberships when users join several tenants.
    'members' => [
        'table' => 'users',
        'user' => 'id',
        'tenant' => 'tenant_id',
    ],

];

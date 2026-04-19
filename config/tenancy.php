<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tenant Resolution Strategy
    |--------------------------------------------------------------------------
    | 'subdomain' — resolve tenant from subdomain: tenant.yourdomain.com
    | 'domain'    — resolve from full custom domain: tenant.com
    |
    */
    'strategy' => env('TENANCY_STRATEGY', 'subdomain'),

    /*
    |--------------------------------------------------------------------------
    | Base Domain (used for subdomain strategy)
    |--------------------------------------------------------------------------
    */
    'base_domain' => env('TENANCY_BASE_DOMAIN', 'yourdomain.com'),

    /*
    |--------------------------------------------------------------------------
    | Database Isolation Strategy
    |--------------------------------------------------------------------------
    | 'shared'   — one database, tenant_id column on all tables (simplest)
    | 'prefix'   — one database, table prefix per tenant (e.g. acme_users)
    | 'database' — separate database per tenant (strongest isolation)
    |
    */
    'database_strategy' => env('TENANCY_DB_STRATEGY', 'shared'),

    /*
    |--------------------------------------------------------------------------
    | Fallback Behavior When No Tenant Resolved
    |--------------------------------------------------------------------------
    | 'abort'    — return 404
    | 'redirect' — redirect to fallback_url
    | 'ignore'   — continue without tenant context
    |
    */
    'fallback'     => env('TENANCY_FALLBACK', 'abort'),
    'fallback_url' => env('TENANCY_FALLBACK_URL', null),
];

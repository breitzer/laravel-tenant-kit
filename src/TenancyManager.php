<?php

namespace Breitzer\TenantKit;

use Illuminate\Contracts\Foundation\Application;
use RuntimeException;

class TenancyManager
{
    protected ?Tenant $currentTenant = null;

    public function __construct(protected Application $app) {}

    /**
     * Set the active tenant for this request.
     */
    public function initialize(Tenant $tenant): void
    {
        $this->currentTenant = $tenant;

        $this->app->instance('tenant', $tenant);

        $this->configureDatabase($tenant);
        $this->configureMail($tenant);
        $this->configureStorage($tenant);
    }

    /**
     * Clear the active tenant (useful in tests or artisan commands).
     */
    public function end(): void
    {
        $this->currentTenant = null;
        $this->app->forgetInstance('tenant');
    }

    public function current(): ?Tenant
    {
        return $this->currentTenant;
    }

    public function check(): bool
    {
        return $this->currentTenant !== null;
    }

    /**
     * Run a callback in the context of a specific tenant.
     */
    public function runFor(Tenant $tenant, callable $callback): mixed
    {
        $previous = $this->currentTenant;
        $this->initialize($tenant);

        try {
            return $callback($tenant);
        } finally {
            if ($previous) {
                $this->initialize($previous);
            } else {
                $this->end();
            }
        }
    }

    protected function configureDatabase(Tenant $tenant): void
    {
        $strategy = config('tenancy.database_strategy', 'prefix');

        if ($strategy === 'prefix') {
            config(['database.connections.mysql.prefix' => $tenant->slug . '_']);
            app('db')->purge();
        } elseif ($strategy === 'database') {
            $dbName = $tenant->setting('database', $tenant->slug);
            config(['database.connections.mysql.database' => $dbName]);
            app('db')->purge();
        }
        // 'shared' strategy: no DB changes needed
    }

    protected function configureMail(Tenant $tenant): void
    {
        if ($fromName = $tenant->setting('mail.from_name')) {
            config(['mail.from.name' => $fromName]);
        }
        if ($fromAddress = $tenant->setting('mail.from_address')) {
            config(['mail.from.address' => $fromAddress]);
        }
    }

    protected function configureStorage(Tenant $tenant): void
    {
        // Point storage disk to tenant-specific folder
        $diskConfig = config('filesystems.disks.local', []);
        $diskConfig['root'] = storage_path("tenants/{$tenant->slug}");
        config(['filesystems.disks.tenant' => $diskConfig]);
    }
}

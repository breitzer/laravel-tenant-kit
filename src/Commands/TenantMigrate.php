<?php

namespace Breitzer\TenantKit\Commands;

use Breitzer\TenantKit\Tenant;
use Breitzer\TenantKit\TenancyManager;
use Illuminate\Console\Command;

class TenantMigrate extends Command
{
    protected $signature = 'tenant:migrate
        {--tenant= : Migrate a single tenant by slug}
        {--fresh : Run migrate:fresh instead of migrate}
        {--seed : Run seeders after migration}
        {--force : Force migrations in production}';

    protected $description = 'Run migrations for all tenants (or a specific one)';

    public function __construct(protected TenancyManager $tenancy)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $tenants = $this->option('tenant')
            ? Tenant::where('slug', $this->option('tenant'))->get()
            : Tenant::active()->get();

        if ($tenants->isEmpty()) {
            $this->warn('No tenants found.');
            return self::SUCCESS;
        }

        foreach ($tenants as $tenant) {
            $this->info("Migrating tenant: {$tenant->name} ({$tenant->slug})");

            $this->tenancy->runFor($tenant, function () {
                $command = $this->option('fresh') ? 'migrate:fresh' : 'migrate';
                $args    = ['--force' => $this->option('force')];

                if ($this->option('seed')) {
                    $args['--seed'] = true;
                }

                $this->call($command, $args);
            });
        }

        $this->info('Done.');
        return self::SUCCESS;
    }
}

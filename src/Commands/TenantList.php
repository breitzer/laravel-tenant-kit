<?php

namespace Breitzer\TenantKit\Commands;

use Breitzer\TenantKit\Tenant;
use Illuminate\Console\Command;

class TenantList extends Command
{
    protected $signature = 'tenant:list {--inactive : Include inactive tenants}';
    protected $description = 'List all tenants';

    public function handle(): int
    {
        $query = $this->option('inactive') ? Tenant::query() : Tenant::active();

        $tenants = $query->orderBy('name')->get(['id', 'name', 'slug', 'domain', 'plan', 'is_active']);

        if ($tenants->isEmpty()) {
            $this->info('No tenants found.');
            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Name', 'Slug', 'Domain', 'Plan', 'Active'],
            $tenants->map(fn($t) => [
                $t->id,
                $t->name,
                $t->slug,
                $t->domain ?? '—',
                $t->plan,
                $t->is_active ? '✓' : '✗',
            ])->toArray()
        );

        return self::SUCCESS;
    }
}

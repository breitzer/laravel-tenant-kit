<?php

namespace Breitzer\TenantKit\Commands;

use Breitzer\TenantKit\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class TenantCreate extends Command
{
    protected $signature = 'tenant:create
        {name : Display name of the tenant}
        {--slug= : URL slug (auto-generated from name if omitted)}
        {--domain= : Custom domain for the tenant}
        {--plan=free : Subscription plan}';

    protected $description = 'Create a new tenant';

    public function handle(): int
    {
        $name = $this->argument('name');
        $slug = $this->option('slug') ?: Str::slug($name);

        if (Tenant::where('slug', $slug)->exists()) {
            $this->error("Tenant with slug '{$slug}' already exists.");
            return self::FAILURE;
        }

        $tenant = Tenant::create([
            'name'      => $name,
            'slug'      => $slug,
            'domain'    => $this->option('domain'),
            'plan'      => $this->option('plan'),
            'is_active' => true,
        ]);

        $this->info("Tenant created:");
        $this->table(
            ['ID', 'Name', 'Slug', 'Domain', 'Plan'],
            [[$tenant->id, $tenant->name, $tenant->slug, $tenant->domain ?? '—', $tenant->plan]]
        );

        return self::SUCCESS;
    }
}

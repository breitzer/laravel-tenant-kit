<?php

namespace Breitzer\TenantKit;

use Breitzer\TenantKit\Commands\TenantCreate;
use Breitzer\TenantKit\Commands\TenantList;
use Breitzer\TenantKit\Commands\TenantMigrate;
use Illuminate\Support\ServiceProvider;

class TenantKitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/tenancy.php', 'tenancy');

        $this->app->singleton(TenancyManager::class, fn($app) => new TenancyManager($app));
        $this->app->alias(TenancyManager::class, 'tenancy');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/tenancy.php' => config_path('tenancy.php'),
        ], 'tenancy-config');

        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
        ], 'tenancy-migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                TenantCreate::class,
                TenantList::class,
                TenantMigrate::class,
            ]);
        }

        // Register middleware alias
        $this->app['router']->aliasMiddleware('tenant', Middleware\ResolveTenant::class);
    }
}

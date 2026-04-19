# laravel-tenant-kit

Lightweight multi-tenancy scaffold for Laravel 11/12. Handles tenant resolution by subdomain or custom domain, database isolation strategies, automatic model scoping, and artisan commands — without pulling in a heavyweight package.

## Install

```bash
composer require breitzer/laravel-tenant-kit
```

Publish config and migration:

```bash
php artisan vendor:publish --tag=tenancy-config
php artisan vendor:publish --tag=tenancy-migrations
php artisan migrate
```

## Configuration

`.env`:

```env
TENANCY_STRATEGY=subdomain        # subdomain | domain
TENANCY_BASE_DOMAIN=yourdomain.com
TENANCY_DB_STRATEGY=shared        # shared | prefix | database
TENANCY_FALLBACK=abort            # abort | redirect | ignore
```

## Middleware

Apply to tenant routes in `routes/web.php` or `bootstrap/app.php`:

```php
// routes/web.php
Route::middleware('tenant')->group(function () {
    Route::get('/dashboard', DashboardController::class);
});
```

The `ResolveTenant` middleware resolves the tenant from the request host, initializes it, and makes it available globally as `app('tenant')`.

## Model scoping

Add `BelongsToTenant` to any model that should be scoped per tenant:

```php
use Breitzer\TenantKit\Concerns\BelongsToTenant;

class Invoice extends Model
{
    use BelongsToTenant;
    // All queries are automatically scoped to the current tenant
    // tenant_id is auto-filled on create
}

// Bypass tenant scope for admin/global queries:
Invoice::withoutTenantScope()->where('status', 'overdue')->get();
```

## Artisan commands

```bash
# Create a tenant
php artisan tenant:create "Acme Corp" --plan=pro --domain=acme.com

# List tenants
php artisan tenant:list
php artisan tenant:list --inactive

# Run migrations for all tenants
php artisan tenant:migrate

# Migrate a specific tenant
php artisan tenant:migrate --tenant=acme

# Fresh migration + seed
php artisan tenant:migrate --fresh --seed --tenant=acme
```

## TenancyManager

Injected directly or via the `tenancy` alias:

```php
use Breitzer\TenantKit\TenancyManager;

class MyService
{
    public function __construct(private TenancyManager $tenancy) {}

    public function doWork(): void
    {
        $tenant = $this->tenancy->current();

        // Run something in another tenant's context
        $this->tenancy->runFor($otherTenant, function ($tenant) {
            // DB prefix / database switched, reverted after callback
        });
    }
}
```

## Database strategies

| Strategy | Isolation | Complexity | Best for |
|----------|-----------|------------|----------|
| `shared` | Low | Low | Small apps, shared schema |
| `prefix` | Medium | Medium | Medium scale, same DB server |
| `database` | High | High | Enterprise, compliance requirements |

## Requirements

- Laravel 11 or 12
- PHP 8.2+

## License

MIT

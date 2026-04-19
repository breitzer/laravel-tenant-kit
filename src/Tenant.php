<?php

namespace Breitzer\TenantKit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'domain',
        'plan',
        'settings',
        'is_active',
    ];

    protected $casts = [
        'settings'  => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Resolve a tenant from a domain or subdomain.
     */
    public static function resolveFromHost(string $host): ?static
    {
        $config = config('tenancy');

        // Check exact domain match first
        $tenant = static::where('domain', $host)->where('is_active', true)->first();

        if ($tenant) {
            return $tenant;
        }

        // Subdomain strategy: strip the base domain and match slug
        if ($config['strategy'] === 'subdomain' && $config['base_domain']) {
            $subdomain = str_replace('.' . $config['base_domain'], '', $host);
            if ($subdomain !== $host) {
                return static::where('slug', $subdomain)->where('is_active', true)->first();
            }
        }

        return null;
    }

    /**
     * Get a setting value with optional default.
     */
    public function setting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings ?? [], $key, $default);
    }

    /**
     * Check if this tenant is on a given plan.
     */
    public function onPlan(string ...$plans): bool
    {
        return in_array($this->plan, $plans, true);
    }

    /**
     * Scope to active tenants only.
     */
    public function scopeActive($query): mixed
    {
        return $query->where('is_active', true);
    }
}

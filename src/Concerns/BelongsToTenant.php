<?php

namespace Breitzer\TenantKit\Concerns;

use Breitzer\TenantKit\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

/**
 * Add to any Eloquent model that belongs to a tenant.
 * Automatically scopes queries and fills tenant_id on create.
 */
trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        // Auto-scope all queries to the current tenant
        static::addGlobalScope('tenant', function (Builder $builder) {
            if ($tenant = app('tenant')) {
                $builder->where(
                    $builder->getModel()->qualifyColumn('tenant_id'),
                    $tenant->id
                );
            }
        });

        // Auto-fill tenant_id on create
        static::creating(function ($model) {
            if (empty($model->tenant_id) && $tenant = app('tenant')) {
                $model->tenant_id = $tenant->id;
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Query without the tenant scope (useful for admin/cross-tenant queries).
     */
    public static function withoutTenantScope(): Builder
    {
        return static::withoutGlobalScope('tenant');
    }
}

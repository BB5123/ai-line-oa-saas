<?php

namespace App\Domain\Tenant\Concerns;

use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Scopes\TenantScope;
use App\Exceptions\MissingTenantContext;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Marks a model as tenant-owned (TI-01, TI-02).
 *
 * Every read is constrained to the active tenant context, and a write without a tenant id
 * is rejected unless the caller supplied one explicitly (seeders and factories do that).
 *
 * Deliberately NOT applied to UserSession: the database session driver writes session rows
 * with no tenant context available, so that model keeps a nullable tenant_id and relies on
 * user_id for isolation.
 */
trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function (Model $model): void {
            if ($model->getAttribute('tenant_id') !== null) {
                return;
            }

            $context = app(TenantContext::class);

            if (! $context->has()) {
                throw MissingTenantContext::forModel($model::class);
            }

            $model->setAttribute('tenant_id', $context->id());
        });
    }

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForTenant(Builder $query, string $tenantId): Builder
    {
        return $query->withoutGlobalScope(TenantScope::class)
            ->where($this->qualifyColumn('tenant_id'), $tenantId);
    }
}

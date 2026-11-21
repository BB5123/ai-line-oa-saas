<?php

namespace App\Domain\Tenant\Scopes;

use App\Exceptions\MissingTenantContext;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Applies the tenant boundary to every query on a tenant-owned model (TI-01, TI-02).
 *
 * Fail-closed: with no active context the query throws instead of silently returning rows
 * from every tenant. Deliberate cross-tenant reads must opt out explicitly with
 * ->withoutGlobalScope(TenantScope::class) and a comment explaining why they are safe.
 *
 * @implements Scope<Model>
 */
final class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $context = app(TenantContext::class);

        if (! $context->has()) {
            throw MissingTenantContext::forModel($model::class);
        }

        $builder->where($model->qualifyColumn('tenant_id'), $context->id());
    }
}

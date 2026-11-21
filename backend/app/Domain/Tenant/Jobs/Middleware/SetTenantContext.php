<?php

namespace App\Domain\Tenant\Jobs\Middleware;

use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Jobs\Concerns\TenantAware;
use App\Domain\Tenant\Models\Tenant;
use App\Support\TenantContext;
use Closure;
use RuntimeException;

/**
 * Establishes and tears down the tenant context around a queued job (TI-03).
 *
 * Rules:
 *   - a TenantAware job whose tenant no longer exists, or is not active, is rejected;
 *   - the context is always forgotten in a finally block, so a worker never leaks it;
 *   - a job that is not TenantAware is left alone: if it touches tenant data, the global
 *     TenantScope throws, which is the intended fail-closed behaviour.
 */
final class SetTenantContext
{
    public function __construct(private readonly TenantContext $context) {}

    /**
     * @param  Closure(object): mixed  $next
     */
    public function handle(object $job, Closure $next): mixed
    {
        if (! $job instanceof TenantAware) {
            return $next($job);
        }

        $tenant = Tenant::query()->find($job->tenantId());

        if ($tenant === null || $tenant->status !== TenantStatus::Active) {
            throw new RuntimeException('Queued job rejected: unknown or inactive tenant.');
        }

        $this->context->set($tenant);

        try {
            return $next($job);
        } finally {
            $this->context->forget();
        }
    }
}

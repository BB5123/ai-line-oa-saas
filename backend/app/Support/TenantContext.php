<?php

namespace App\Support;

use App\Domain\Tenant\Models\Tenant;
use App\Exceptions\MissingTenantContext;
use Closure;

/**
 * Request-scoped tenant holder (TI-01).
 *
 * The tenant is established by ResolveTenantContext from the authenticated user's ACTIVE
 * membership. Nothing in a request body or query string may set it.
 *
 * Bound as a scoped singleton in AppServiceProvider, so a long-running worker (queue) gets
 * a fresh instance per job rather than leaking the previous tenant.
 */
final class TenantContext
{
    private ?Tenant $tenant = null;

    public function set(Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function forget(): void
    {
        $this->tenant = null;
    }

    public function has(): bool
    {
        return $this->tenant !== null;
    }

    public function id(): ?string
    {
        return $this->tenant?->getKey();
    }

    public function tenant(): ?Tenant
    {
        return $this->tenant;
    }

    /**
     * @throws MissingTenantContext
     */
    public function require(): Tenant
    {
        return $this->tenant ?? throw MissingTenantContext::forModel(Tenant::class);
    }

    /**
     * Run a callback with the given tenant active, restoring the previous context afterwards.
     *
     * @param  Closure(): mixed  $callback
     */
    public function run(string $tenantId, Closure $callback): mixed
    {
        $previous = $this->tenant;

        $resolved = Tenant::query()->find($tenantId);

        $this->tenant = $resolved ?? (new Tenant)->forceFill(['id' => $tenantId]);

        try {
            return $callback();
        } finally {
            $this->tenant = $previous;
        }
    }
}

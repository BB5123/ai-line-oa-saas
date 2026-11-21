<?php

namespace App\Http\Middleware;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Scopes\TenantScope;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Establishes the tenant context for a request (TI-01, TI-02).
 *
 * Resolution order:
 *   1. the route {tenant} parameter (already validated against membership),
 *   2. the configured tenant header (a selector, never an authority),
 *   3. the caller's single active membership.
 *
 * A tenant that the caller does not actively belong to always yields 403 - the same
 * response whether or not the tenant exists, so tenant ids cannot be enumerated.
 *
 * Runs per route AFTER auth, so $request->user() is populated.
 */
final class ResolveTenantContext
{
    public function __construct(private readonly TenantContext $context) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return $next($request);
        }

        $routeTenant = $request->route()?->parameter('tenant');

        if ($routeTenant instanceof Tenant) {
            return $this->establish($request, $next, (string) $user->getKey(), (string) $routeTenant->getKey());
        }

        if (is_string($routeTenant) && $routeTenant !== '') {
            return Str::isUuid($routeTenant)
                ? $this->establish($request, $next, (string) $user->getKey(), $routeTenant)
                : $this->deny();
        }

        $header = $request->header((string) config('tenancy.header', 'X-Tenant-Id'));

        if (is_string($header) && $header !== '') {
            // A selector that is present but malformed is rejected, never ignored.
            return Str::isUuid($header)
                ? $this->establish($request, $next, (string) $user->getKey(), $header)
                : $this->deny();
        }

        $single = $this->singleActiveTenantId($request);

        if ($single === null) {
            $this->context->forget();

            return $next($request);
        }

        return $this->establish($request, $next, (string) $user->getKey(), $single);
    }

    private function establish(Request $request, Closure $next, string $userId, string $tenantId): Response
    {
        $tenant = $this->resolvePermittedTenant($userId, $tenantId);

        if ($tenant === null) {
            return $this->deny();
        }

        $this->context->set($tenant);

        // Pseudonymous tenant reference in every log line (TI-09).
        Log::withContext(['tenant_id' => $tenant->getKey()]);

        return $next($request);
    }

    private function singleActiveTenantId(Request $request): ?string
    {
        $user = $request->user();

        if ($user === null) {
            return null;
        }

        // Deliberate cross-tenant read of the caller's OWN memberships: this is the
        // selector resolution path, so the ambient context is not yet established.
        $tenantIds = TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->where('user_id', $user->getKey())
            ->where('status', MembershipStatus::Active->value)
            ->pluck('tenant_id')
            ->unique()
            ->values();

        return $tenantIds->count() === 1 ? (string) $tenantIds->first() : null;
    }

    private function resolvePermittedTenant(string $userId, string $tenantId): ?Tenant
    {
        $permitted = TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->where('user_id', $userId)
            ->where('tenant_id', $tenantId)
            ->where('status', MembershipStatus::Active->value)
            ->exists();

        if (! $permitted) {
            return null;
        }

        $tenant = Tenant::query()->find($tenantId);

        if ($tenant === null || $tenant->status !== TenantStatus::Active) {
            return null;
        }

        return $tenant;
    }

    private function deny(): Response
    {
        return response()->json(['message' => 'Tenant access denied.'], Response::HTTP_FORBIDDEN);
    }
}

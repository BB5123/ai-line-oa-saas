<?php

namespace App\Domain\Authorization;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Enums\RoleArea;
use App\Domain\Identity\Enums\RoleKey;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Scopes\TenantScope;

/**
 * Single decision point for "may this user do X in this tenant?" (DAB-1.0 §3).
 *
 * Deny by default, in this order: kill switch -> known key -> tenant-area key -> user ->
 * tenant -> ACTIVE membership -> tenant role -> PB-1.0 role matrix cell.
 *
 * This is the path that *establishes* the tenant boundary, so it looks the membership up
 * with an explicit tenant_id and an explicit opt-out of the ambient TenantScope. That is
 * safe because the tenant here is a first-class argument, not request input.
 */
final class AuthorizationService
{
    public function __construct(private readonly KillSwitch $killSwitch) {}

    public function can(?User $user, string $permissionKey, ?Tenant $tenant = null): bool
    {
        if (! $this->killSwitch->isEnforced()) {
            return false;
        }

        if (! PermissionRegistry::has($permissionKey)) {
            return false;
        }

        if (PermissionRegistry::all()[$permissionKey]['area'] !== 'tenant') {
            return false;
        }

        if ($user === null || $tenant === null) {
            return false;
        }

        if ($tenant->status !== TenantStatus::Active) {
            return false;
        }

        $roleKey = $this->roleKeyFor($user, $tenant);

        if ($roleKey === null) {
            return false;
        }

        return RoleMatrix::grants($roleKey, $permissionKey);
    }

    /**
     * The tenant role of the caller in the given tenant, or null when they hold no ACTIVE
     * membership there (or hold a platform role, which never grants tenant actions - CT-10).
     */
    public function roleKeyFor(?User $user, ?Tenant $tenant): ?string
    {
        if ($user === null || $tenant === null) {
            return null;
        }

        $membership = TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->with('role')
            ->where('user_id', $user->getKey())
            ->where('tenant_id', $tenant->getKey())
            ->where('status', MembershipStatus::Active->value)
            ->first();

        $role = $membership?->role;

        if ($role === null || $role->area !== RoleArea::Tenant) {
            return null;
        }

        return $role->key;
    }

    public function isOwner(?User $user, ?Tenant $tenant): bool
    {
        return $this->roleKeyFor($user, $tenant) === RoleKey::Owner->value;
    }

    /**
     * DEC-STAGE0-06: there is no platform-staff table in Stage 0 (staff management and
     * support_access_grants belong to the deferred D13 domain). The platform role is read
     * from a `platform_role_key` attribute when present, and denied otherwise.
     */
    public function canPlatform(?User $user, string $permissionKey): bool
    {
        if (! $this->killSwitch->isEnforced()) {
            return false;
        }

        if (! PermissionRegistry::has($permissionKey)) {
            return false;
        }

        if ($user === null || PermissionRegistry::all()[$permissionKey]['area'] !== 'platform') {
            return false;
        }

        $roleKey = $user->getAttribute('platform_role_key');

        if (! is_string($roleKey)) {
            return false;
        }

        $role = RoleKey::tryFrom($roleKey);

        if ($role === null || $role->area() !== RoleArea::Platform) {
            return false;
        }

        return RoleMatrix::grants($role->value, $permissionKey);
    }
}

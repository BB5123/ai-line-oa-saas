<?php

namespace App\Policies;

use App\Domain\Authorization\AuthorizationService;
use App\Domain\Authorization\PermissionRegistry;
use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Enums\RoleKey;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Scopes\TenantScope;

/**
 * Membership administration (DAB-1.0 R02, PB-1.0 §6.2 / §8).
 *
 * Beyond the permission key, the following binding conditions are enforced:
 *   - an admin may not change or remove an owner,
 *   - nobody may change their own role (no self-escalation),
 *   - the last active owner can never be removed.
 *
 * The tenant is always taken from the target model, never from request input.
 */
final class TenantMembershipPolicy
{
    public function __construct(private readonly AuthorizationService $authorization) {}

    public function viewAny(User $user, Tenant $tenant): bool
    {
        return $this->authorization->can($user, PermissionRegistry::TENANT_MEMBER_VIEW, $tenant);
    }

    public function invite(User $user, Tenant $tenant): bool
    {
        return $this->authorization->can($user, PermissionRegistry::TENANT_MEMBER_INVITE, $tenant);
    }

    /**
     * Assigning the owner role is reserved for existing owners, so an admin cannot escalate
     * anyone (including themselves) to owner (PB-1.0 §8).
     */
    public function assignOwner(User $user, Tenant $tenant): bool
    {
        return $this->authorization->isOwner($user, $tenant);
    }

    public function update(User $user, TenantMembership $membership): bool
    {
        $tenant = $membership->tenant;

        if ($tenant === null) {
            return false;
        }

        if (! $this->authorization->can($user, PermissionRegistry::TENANT_MEMBER_UPDATE_ROLE, $tenant)) {
            return false;
        }

        // No self role change: prevents self-escalation entirely.
        if ((string) $membership->user_id === (string) $user->getKey()) {
            return false;
        }

        return $this->mayActOnTargetRole($user, $tenant, $membership);
    }

    public function delete(User $user, TenantMembership $membership): bool
    {
        $tenant = $membership->tenant;

        if ($tenant === null) {
            return false;
        }

        if (! $this->authorization->can($user, PermissionRegistry::TENANT_MEMBER_REMOVE, $tenant)) {
            return false;
        }

        if (! $this->mayActOnTargetRole($user, $tenant, $membership)) {
            return false;
        }

        return ! $this->isLastActiveOwner($membership);
    }

    /**
     * An owner target may only be touched by another owner.
     */
    private function mayActOnTargetRole(User $user, Tenant $tenant, TenantMembership $membership): bool
    {
        if ($membership->role?->key !== RoleKey::Owner->value) {
            return true;
        }

        return $this->authorization->isOwner($user, $tenant);
    }

    private function isLastActiveOwner(TenantMembership $membership): bool
    {
        if ($membership->role?->key !== RoleKey::Owner->value) {
            return false;
        }

        if ($membership->status !== MembershipStatus::Active) {
            return false;
        }

        return ! TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->where('tenant_id', $membership->tenant_id)
            ->whereKeyNot($membership->getKey())
            ->where('status', MembershipStatus::Active->value)
            ->whereHas('role', fn ($query) => $query->where('key', RoleKey::Owner->value))
            ->exists();
    }
}

<?php

namespace Tests\Support;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Models\Tenant;

/**
 * Small fixture helpers shared by the API and isolation tests.
 */
trait BuildsTenancy
{
    protected function makeTenant(?string $name = null): Tenant
    {
        return Tenant::factory()->create([
            'status' => TenantStatus::Active,
            'name' => $name ?? 'Tenant '.substr(bin2hex(random_bytes(4)), 0, 6),
        ]);
    }

    protected function member(Tenant $tenant, string $roleKey): User
    {
        $user = User::factory()->create();

        $this->addMembership($user, $tenant, $roleKey);

        return $user;
    }

    /**
     * Create a fresh user and return their membership (needed when the membership id matters).
     */
    protected function memberOf(Tenant $tenant, string $roleKey): TenantMembership
    {
        return $this->addMembership(User::factory()->create(), $tenant, $roleKey);
    }

    protected function addMembership(User $user, Tenant $tenant, string $roleKey): TenantMembership
    {
        return TenantMembership::factory()->create([
            'tenant_id' => $tenant->getKey(),
            'user_id' => $user->getKey(),
            'role_id' => Role::query()->where('key', $roleKey)->firstOrFail()->getKey(),
            'status' => MembershipStatus::Active,
            'joined_at' => now(),
        ]);
    }
}

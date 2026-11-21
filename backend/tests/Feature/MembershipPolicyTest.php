<?php

namespace Tests\Feature;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Models\Tenant;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Membership administration binding conditions (PB-1.0 §6.2, §8).
 */
final class MembershipPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    #[Test]
    public function an_owner_may_change_another_members_role(): void
    {
        $tenant = $this->activeTenant();
        $owner = $this->memberUser($tenant, 'owner');
        $target = $this->member($tenant, 'viewer');

        $this->actingAs($owner);

        $this->assertTrue(Gate::allows('update', $target));
    }

    #[Test]
    public function a_viewer_may_not_change_roles(): void
    {
        $tenant = $this->activeTenant();
        $viewer = $this->memberUser($tenant, 'viewer');
        $target = $this->member($tenant, 'agent');

        $this->actingAs($viewer);

        $this->assertFalse(Gate::allows('update', $target));
    }

    #[Test]
    public function an_admin_may_not_change_an_owner(): void
    {
        $tenant = $this->activeTenant();
        $admin = $this->memberUser($tenant, 'tenant_admin');
        $owner = $this->member($tenant, 'owner');

        $this->actingAs($admin);

        $this->assertFalse(Gate::allows('update', $owner));
        $this->assertFalse(Gate::allows('delete', $owner));
    }

    #[Test]
    public function nobody_may_change_their_own_role(): void
    {
        $tenant = $this->activeTenant();
        $membership = $this->member($tenant, 'owner');

        $this->actingAs($membership->user);

        $this->assertFalse(Gate::allows('update', $membership));
    }

    #[Test]
    public function the_last_active_owner_cannot_be_removed(): void
    {
        $tenant = $this->activeTenant();
        $owner = $this->member($tenant, 'owner');
        $other = $this->member($tenant, 'owner');

        $this->actingAs($owner->user);

        $this->assertTrue(Gate::allows('delete', $other));

        $other->delete();

        $this->assertFalse(Gate::allows('delete', $owner));
    }

    #[Test]
    public function a_member_of_another_tenant_cannot_act_here(): void
    {
        $tenant = $this->activeTenant();
        $foreignTenant = $this->activeTenant();

        $foreignOwner = $this->memberUser($foreignTenant, 'owner');
        $target = $this->member($tenant, 'viewer');

        $this->actingAs($foreignOwner);

        $this->assertFalse(Gate::allows('update', $target));
        $this->assertFalse(Gate::allows('delete', $target));
    }

    private function activeTenant(): Tenant
    {
        return Tenant::factory()->create(['status' => TenantStatus::Active]);
    }

    private function memberUser(Tenant $tenant, string $roleKey): User
    {
        return $this->member($tenant, $roleKey)->user;
    }

    private function member(Tenant $tenant, string $roleKey): TenantMembership
    {
        return TenantMembership::factory()->create([
            'tenant_id' => $tenant->getKey(),
            'user_id' => User::factory()->create()->getKey(),
            'role_id' => Role::query()->where('key', $roleKey)->firstOrFail()->getKey(),
            'status' => MembershipStatus::Active,
            'joined_at' => now(),
        ]);
    }
}

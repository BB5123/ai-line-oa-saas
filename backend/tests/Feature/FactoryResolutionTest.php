<?php

namespace Tests\Feature;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Permission;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantInvitation;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Identity\Models\UserSession;
use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Models\TenantBusinessProfile;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Domain models live outside App\Models, so Laravel cannot infer the factory namespace.
 * Every model must therefore resolve its factory explicitly via newFactory().
 */
final class FactoryResolutionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    #[Test]
    public function every_domain_model_resolves_its_factory(): void
    {
        $user = User::factory()->create();
        $tenant = Tenant::factory()->create();
        $role = Role::query()->where('key', 'owner')->firstOrFail();

        $membership = TenantMembership::factory()->create([
            'tenant_id' => $tenant->getKey(),
            'user_id' => $user->getKey(),
            'role_id' => $role->getKey(),
            'status' => MembershipStatus::Active,
        ]);

        $invitation = TenantInvitation::factory()->create([
            'tenant_id' => $tenant->getKey(),
            'role_id' => $role->getKey(),
        ]);

        $profile = TenantBusinessProfile::factory()->create(['tenant_id' => $tenant->getKey()]);

        $session = UserSession::factory()->create([
            'user_id' => $user->getKey(),
            'tenant_id' => $tenant->getKey(),
        ]);

        $permission = Permission::factory()->create();

        $this->assertTrue($user->exists);
        $this->assertTrue($tenant->exists);
        $this->assertTrue($membership->exists);
        $this->assertTrue($invitation->exists);
        $this->assertTrue($profile->exists);
        $this->assertTrue($session->exists);
        $this->assertTrue($permission->exists);
    }
}

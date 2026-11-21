<?php

namespace Tests\Feature;

use App\Domain\Authorization\AuthorizationService;
use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Permission;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Models\Tenant;
use App\Support\TenantContext;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PermissionSeedTest extends TestCase
{
    use RefreshDatabase;

    private const EXPECTED_GRANTS = [
        'owner' => 38,
        'tenant_admin' => 35,
        'bot_manager' => 17,
        'agent' => 7,
        'viewer' => 5,
        'platform_super_admin' => 16,
        'platform_operations' => 11,
        'platform_finance' => 6,
        'platform_support' => 5,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeding_creates_expected_row_counts(): void
    {
        $this->assertSame(57, Permission::query()->count());
        $this->assertSame(9, Role::query()->count());
        $this->assertSame(140, DB::table('role_permissions')->count());
    }

    public function test_per_role_grant_counts_match_the_matrix(): void
    {
        $counts = DB::table('role_permissions')
            ->join('roles', 'roles.id', '=', 'role_permissions.role_id')
            ->groupBy('roles.key')
            ->selectRaw('roles.key, count(*) as total')
            ->pluck('total', 'key')
            ->all();

        foreach (self::EXPECTED_GRANTS as $role => $expected) {
            $this->assertSame($expected, (int) ($counts[$role] ?? 0), "Grant count mismatch for {$role}");
        }
    }

    public function test_seeding_twice_does_not_change_row_counts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(57, Permission::query()->count());
        $this->assertSame(9, Role::query()->count());
        $this->assertSame(140, DB::table('role_permissions')->count());
    }

    public function test_owner_can_update_tenant_settings_in_own_tenant(): void
    {
        [$user, $tenant] = $this->memberWithRole('owner');

        $this->assertTrue($this->service()->can($user, 'tenant.settings.update', $tenant));
    }

    public function test_viewer_cannot_update_tenant_settings(): void
    {
        [$user, $tenant] = $this->memberWithRole('viewer');

        $this->assertFalse($this->service()->can($user, 'tenant.settings.update', $tenant));
    }

    public function test_user_without_membership_is_denied(): void
    {
        $user = $this->makeUser();
        $tenant = $this->makeTenant();

        $this->assertFalse($this->service()->can($user, 'tenant.settings.update', $tenant));
    }

    public function test_owner_cannot_use_a_platform_key_through_tenant_check(): void
    {
        [$user, $tenant] = $this->memberWithRole('owner');

        $this->assertFalse($this->service()->can($user, 'platform.tenant.view', $tenant));
    }

    public function test_every_check_is_false_when_enforcement_is_off(): void
    {
        [$user, $tenant] = $this->memberWithRole('owner');
        config(['permissions.enforce' => false]);

        $service = $this->service();

        $this->assertFalse($service->can($user, 'tenant.settings.update', $tenant));
        $this->assertFalse($service->can($user, 'tenant.settings.view', $tenant));
    }

    public function test_suspended_membership_is_denied(): void
    {
        [$user, $tenant] = $this->memberWithRole('owner');

        app(TenantContext::class)->run($tenant->getKey(), function () use ($user): void {
            TenantMembership::query()
                ->where('user_id', $user->getKey())
                ->update(['status' => MembershipStatus::Suspended->value]);
        });

        $this->assertFalse($this->service()->can($user, 'tenant.settings.update', $tenant));
    }

    public function test_suspended_tenant_is_denied(): void
    {
        [$user, $tenant] = $this->memberWithRole('owner');
        $tenant->update(['status' => TenantStatus::Suspended]);

        $this->assertFalse($this->service()->can($user, 'tenant.settings.update', $tenant));
    }

    public function test_platform_check_denies_users_without_platform_role(): void
    {
        $user = $this->makeUser();

        $this->assertFalse($this->service()->canPlatform($user, 'platform.tenant.view'));
    }

    public function test_platform_check_grants_by_platform_role_key_attribute(): void
    {
        $user = $this->makeUser();
        $user->setAttribute('platform_role_key', 'platform_support');

        $this->assertTrue($this->service()->canPlatform($user, 'platform.tenant.view'));
        $this->assertFalse($this->service()->canPlatform($user, 'platform.tenant.status.manage'));
    }

    /**
     * @return array{0: User, 1: Tenant}
     */
    private function memberWithRole(string $roleKey): array
    {
        $user = $this->makeUser();
        $tenant = $this->makeTenant();

        TenantMembership::factory()->create([
            'user_id' => $user->getKey(),
            'tenant_id' => $tenant->getKey(),
            'role_id' => Role::query()->where('key', $roleKey)->firstOrFail()->getKey(),
            'status' => MembershipStatus::Active,
            'joined_at' => now(),
        ]);

        return [$user, $tenant];
    }

    private function makeUser(): User
    {
        return User::factory()->create();
    }

    private function makeTenant(): Tenant
    {
        return Tenant::factory()->create(['status' => TenantStatus::Active]);
    }

    private function service(): AuthorizationService
    {
        return app(AuthorizationService::class);
    }
}

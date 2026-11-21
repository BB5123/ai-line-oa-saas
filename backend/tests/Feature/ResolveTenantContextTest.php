<?php

namespace Tests\Feature;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Models\Tenant;
use App\Support\TenantContext;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Tenant resolution from authentication and membership only (TI-01).
 * A selector that the caller does not hold an ACTIVE membership for is always 403.
 */
final class ResolveTenantContextTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        Route::middleware(['auth:sanctum', 'tenant'])->get('/_t/ping', fn () => response()->json([
            'tenant' => app(TenantContext::class)->id(),
        ]));
    }

    #[Test]
    public function a_single_active_membership_selects_the_tenant(): void
    {
        [$user, $tenant] = $this->userWithRole('owner');
        Sanctum::actingAs($user);

        $this->getJson('/_t/ping')
            ->assertOk()
            ->assertJson(['tenant' => $tenant->getKey()]);
    }

    #[Test]
    public function two_memberships_without_a_selector_leave_the_context_empty(): void
    {
        [$user, $first] = $this->userWithRole('owner');
        $this->addMembership($user, Tenant::factory()->create(), 'viewer');
        Sanctum::actingAs($user);

        $this->getJson('/_t/ping')
            ->assertOk()
            ->assertJson(['tenant' => null]);

        $this->assertNotNull($first);
    }

    #[Test]
    public function the_header_selects_the_tenant_when_the_caller_belongs_to_it(): void
    {
        [$user] = $this->userWithRole('owner');
        $second = Tenant::factory()->create();
        $this->addMembership($user, $second, 'viewer');
        Sanctum::actingAs($user);

        $this->getJson('/_t/ping', ['X-Tenant-Id' => $second->getKey()])
            ->assertOk()
            ->assertJson(['tenant' => $second->getKey()]);
    }

    #[Test]
    public function a_tenant_the_caller_does_not_belong_to_is_forbidden(): void
    {
        [$user] = $this->userWithRole('owner');
        $foreign = Tenant::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/_t/ping', ['X-Tenant-Id' => $foreign->getKey()])
            ->assertForbidden()
            ->assertJson(['message' => 'Tenant access denied.']);
    }

    #[Test]
    public function a_suspended_membership_is_forbidden(): void
    {
        [$user, $tenant] = $this->userWithRole('owner');

        app(TenantContext::class)->run($tenant->getKey(), function () use ($user, $tenant): void {
            TenantMembership::query()
                ->where('user_id', $user->getKey())
                ->where('tenant_id', $tenant->getKey())
                ->update(['status' => MembershipStatus::Suspended->value]);
        });

        Sanctum::actingAs($user);

        $this->getJson('/_t/ping', ['X-Tenant-Id' => $tenant->getKey()])
            ->assertForbidden();
    }

    #[Test]
    public function a_suspended_tenant_is_forbidden(): void
    {
        [$user, $tenant] = $this->userWithRole('owner');
        $tenant->update(['status' => TenantStatus::Suspended]);
        Sanctum::actingAs($user);

        $this->getJson('/_t/ping', ['X-Tenant-Id' => $tenant->getKey()])
            ->assertForbidden();
    }

    #[Test]
    public function a_malformed_header_is_forbidden(): void
    {
        [$user] = $this->userWithRole('owner');
        Sanctum::actingAs($user);

        $this->getJson('/_t/ping', ['X-Tenant-Id' => 'not-a-uuid'])
            ->assertForbidden();
    }

    #[Test]
    public function an_unauthenticated_request_is_unauthorized(): void
    {
        $this->getJson('/_t/ping')->assertUnauthorized();
    }

    /**
     * @return array{0: User, 1: Tenant}
     */
    private function userWithRole(string $roleKey): array
    {
        $user = User::factory()->create();
        $tenant = Tenant::factory()->create(['status' => TenantStatus::Active]);
        $this->addMembership($user, $tenant, $roleKey);

        return [$user, $tenant];
    }

    private function addMembership(User $user, Tenant $tenant, string $roleKey): TenantMembership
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

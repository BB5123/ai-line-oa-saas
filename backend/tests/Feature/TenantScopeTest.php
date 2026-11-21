<?php

namespace Tests\Feature;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Models\Tenant;
use App\Exceptions\MissingTenantContext;
use App\Support\TenantContext;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * The tenant global scope is fail-closed (TI-01, TI-02).
 */
final class TenantScopeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    #[Test]
    public function querying_without_a_context_throws(): void
    {
        $this->expectException(MissingTenantContext::class);

        TenantMembership::query()->count();
    }

    #[Test]
    public function a_query_only_returns_rows_of_the_active_tenant(): void
    {
        [$tenantA, $tenantB] = [Tenant::factory()->create(), Tenant::factory()->create()];
        $roleId = Role::query()->where('key', 'owner')->firstOrFail()->getKey();

        foreach ([$tenantA, $tenantB] as $tenant) {
            TenantMembership::factory()->create([
                'tenant_id' => $tenant->getKey(),
                'user_id' => User::factory()->create()->getKey(),
                'role_id' => $roleId,
                'status' => MembershipStatus::Active,
            ]);
        }

        $ids = app(TenantContext::class)->run(
            $tenantA->getKey(),
            fn () => TenantMembership::query()->pluck('tenant_id')->unique()->all(),
        );

        $this->assertSame([$tenantA->getKey()], array_values($ids));
    }

    #[Test]
    public function creating_without_a_context_and_without_a_tenant_id_throws(): void
    {
        $this->expectException(MissingTenantContext::class);

        TenantMembership::factory()->create([
            'tenant_id' => null,
            'role_id' => Role::query()->where('key', 'owner')->firstOrFail()->getKey(),
        ]);
    }

    #[Test]
    public function creating_with_an_explicit_tenant_id_needs_no_context(): void
    {
        $tenant = Tenant::factory()->create();

        $membership = TenantMembership::factory()->create([
            'tenant_id' => $tenant->getKey(),
            'user_id' => User::factory()->create()->getKey(),
            'role_id' => Role::query()->where('key', 'owner')->firstOrFail()->getKey(),
        ]);

        $this->assertSame($tenant->getKey(), $membership->tenant_id);
    }

    #[Test]
    public function creating_within_a_context_fills_the_tenant_id(): void
    {
        $tenant = Tenant::factory()->create();
        $context = app(TenantContext::class);

        $membership = $context->run($tenant->getKey(), fn () => TenantMembership::factory()->create([
            'tenant_id' => null,
            'user_id' => User::factory()->create()->getKey(),
            'role_id' => Role::query()->where('key', 'owner')->firstOrFail()->getKey(),
        ]));

        $this->assertSame($tenant->getKey(), $membership->tenant_id);
    }
}

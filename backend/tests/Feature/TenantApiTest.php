<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\BuildsTenancy;
use Tests\TestCase;

/**
 * Tenant profile endpoints (DAB-1.0 R01), allow and deny.
 */
final class TenantApiTest extends TestCase
{
    use BuildsTenancy, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function the_tenant_list_only_contains_the_callers_tenants(): void
    {
        $mine = $this->makeTenant('Mine');
        $other = $this->makeTenant('Other');
        $user = $this->member($mine, 'owner');
        $this->member($other, 'owner');

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/tenants')->assertOk();

        $ids = array_column($response->json('data'), 'id');

        $this->assertSame([$mine->getKey()], $ids);
        $this->assertNotContains($other->getKey(), $ids);
    }

    #[Test]
    public function an_owner_can_read_their_tenant(): void
    {
        $tenant = $this->makeTenant();
        Sanctum::actingAs($this->member($tenant, 'owner'));

        $this->getJson('/api/v1/tenants/'.$tenant->getKey())
            ->assertOk()
            ->assertJsonPath('data.id', $tenant->getKey());
    }

    #[Test]
    public function a_viewer_can_read_the_tenant_profile(): void
    {
        $tenant = $this->makeTenant();
        Sanctum::actingAs($this->member($tenant, 'viewer'));

        $this->getJson('/api/v1/tenants/'.$tenant->getKey())->assertOk();
    }

    #[Test]
    public function a_member_of_another_tenant_is_forbidden(): void
    {
        $mine = $this->makeTenant();
        $other = $this->makeTenant();

        Sanctum::actingAs($this->member($mine, 'owner'));

        $this->getJson('/api/v1/tenants/'.$other->getKey())->assertForbidden();
        $this->patchJson('/api/v1/tenants/'.$other->getKey(), ['name' => 'Hacked'])->assertForbidden();
    }

    #[Test]
    public function an_owner_can_update_the_tenant_profile(): void
    {
        $tenant = $this->makeTenant('Before');
        Sanctum::actingAs($this->member($tenant, 'owner'));

        $this->patchJson('/api/v1/tenants/'.$tenant->getKey(), ['name' => 'After'])
            ->assertOk()
            ->assertJsonPath('data.name', 'After');

        $this->assertSame('After', $tenant->fresh()?->name);
    }

    #[Test]
    public function a_viewer_cannot_update_the_tenant_profile(): void
    {
        $tenant = $this->makeTenant('Before');
        Sanctum::actingAs($this->member($tenant, 'viewer'));

        $this->patchJson('/api/v1/tenants/'.$tenant->getKey(), ['name' => 'After'])
            ->assertForbidden();

        $this->assertSame('Before', $tenant->fresh()?->name);
    }

    #[Test]
    public function an_agent_cannot_update_the_tenant_profile(): void
    {
        $tenant = $this->makeTenant('Before');
        Sanctum::actingAs($this->member($tenant, 'agent'));

        $this->patchJson('/api/v1/tenants/'.$tenant->getKey(), ['name' => 'After'])
            ->assertForbidden();
    }

    #[Test]
    public function an_unauthenticated_request_is_unauthorized(): void
    {
        $tenant = $this->makeTenant();

        $this->getJson('/api/v1/tenants')->assertUnauthorized();
        $this->getJson('/api/v1/tenants/'.$tenant->getKey())->assertUnauthorized();
        $this->getJson('/api/v1/me')->assertUnauthorized();
    }
}

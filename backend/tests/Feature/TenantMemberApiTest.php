<?php

namespace Tests\Feature;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Scopes\TenantScope;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\BuildsTenancy;
use Tests\TestCase;

/**
 * Membership administration endpoints (DAB-1.0 R02), allow and deny.
 */
final class TenantMemberApiTest extends TestCase
{
    use BuildsTenancy, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function an_owner_can_list_the_members_of_their_tenant_only(): void
    {
        $tenant = $this->makeTenant();
        $other = $this->makeTenant();

        $owner = $this->member($tenant, 'owner');
        $viewer = $this->member($tenant, 'viewer');
        $foreigner = $this->member($other, 'owner');

        Sanctum::actingAs($owner);

        $response = $this->getJson('/api/v1/tenants/'.$tenant->getKey().'/members')->assertOk();

        $emails = array_column(array_column($response->json('data'), 'user'), 'email');

        $this->assertContains($owner->email, $emails);
        $this->assertContains($viewer->email, $emails);
        $this->assertNotContains($foreigner->email, $emails);
    }

    #[Test]
    public function a_viewer_cannot_list_members(): void
    {
        $tenant = $this->makeTenant();
        Sanctum::actingAs($this->member($tenant, 'viewer'));

        $this->getJson('/api/v1/tenants/'.$tenant->getKey().'/members')->assertForbidden();
    }

    #[Test]
    public function an_owner_can_change_a_members_role(): void
    {
        $tenant = $this->makeTenant();
        $owner = $this->member($tenant, 'owner');
        $target = $this->member($tenant, 'viewer');

        Sanctum::actingAs($owner);

        $this->patchJson(
            '/api/v1/tenants/'.$tenant->getKey().'/members/'.$this->membershipId($target->email, $tenant->getKey()),
            ['role' => 'agent'],
        )->assertOk()->assertJsonPath('data.role', 'agent');
    }

    #[Test]
    public function an_admin_cannot_change_an_owner_role(): void
    {
        $tenant = $this->makeTenant();
        $admin = $this->member($tenant, 'tenant_admin');
        $owner = $this->member($tenant, 'owner');

        Sanctum::actingAs($admin);

        $this->patchJson(
            '/api/v1/tenants/'.$tenant->getKey().'/members/'.$this->membershipId($owner->email, $tenant->getKey()),
            ['role' => 'viewer'],
        )->assertForbidden();
    }

    #[Test]
    public function a_user_cannot_change_their_own_role(): void
    {
        $tenant = $this->makeTenant();
        $owner = $this->member($tenant, 'owner');

        Sanctum::actingAs($owner);

        $this->patchJson(
            '/api/v1/tenants/'.$tenant->getKey().'/members/'.$this->membershipId($owner->email, $tenant->getKey()),
            ['role' => 'viewer'],
        )->assertForbidden();
    }

    #[Test]
    public function an_owner_can_revoke_a_member(): void
    {
        $tenant = $this->makeTenant();
        $owner = $this->member($tenant, 'owner');
        $target = $this->member($tenant, 'agent');
        $membershipId = $this->membershipId($target->email, $tenant->getKey());

        Sanctum::actingAs($owner);

        $this->deleteJson('/api/v1/tenants/'.$tenant->getKey().'/members/'.$membershipId)
            ->assertNoContent();

        $membership = TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->findOrFail($membershipId);

        $this->assertSame(MembershipStatus::Revoked, $membership->status);
    }

    #[Test]
    public function the_last_owner_cannot_be_removed(): void
    {
        $tenant = $this->makeTenant();
        $owner = $this->member($tenant, 'owner');

        Sanctum::actingAs($owner);

        $this->deleteJson(
            '/api/v1/tenants/'.$tenant->getKey().'/members/'.$this->membershipId($owner->email, $tenant->getKey()),
        )->assertForbidden();
    }

    #[Test]
    public function an_owner_can_invite_a_member_and_the_token_is_not_returned(): void
    {
        $tenant = $this->makeTenant();
        Sanctum::actingAs($this->member($tenant, 'owner'));

        $response = $this->postJson('/api/v1/tenants/'.$tenant->getKey().'/invitations', [
            'email' => 'new-agent@example.test',
            'role' => 'agent',
        ])->assertCreated();

        $this->assertSame('pending', $response->json('data.status'));
        $this->assertArrayNotHasKey('token', $response->json('data'));
        $this->assertArrayNotHasKey('token_hash', $response->json('data'));

        $this->assertSame(1, DB::table('tenant_invitations')->count());
        $this->assertNotSame(
            'pending',
            DB::table('tenant_invitations')->value('token_hash'),
            'the raw token must never be stored',
        );
    }

    #[Test]
    public function a_viewer_cannot_invite(): void
    {
        $tenant = $this->makeTenant();
        Sanctum::actingAs($this->member($tenant, 'viewer'));

        $this->postJson('/api/v1/tenants/'.$tenant->getKey().'/invitations', [
            'email' => 'new-agent@example.test',
            'role' => 'agent',
        ])->assertForbidden();
    }

    #[Test]
    public function an_admin_cannot_invite_an_owner(): void
    {
        $tenant = $this->makeTenant();
        Sanctum::actingAs($this->member($tenant, 'tenant_admin'));

        $this->postJson('/api/v1/tenants/'.$tenant->getKey().'/invitations', [
            'email' => 'sneaky@example.test',
            'role' => 'owner',
        ])->assertForbidden();
    }

    #[Test]
    public function a_platform_role_cannot_be_invited_into_a_tenant(): void
    {
        $tenant = $this->makeTenant();
        Sanctum::actingAs($this->member($tenant, 'owner'));

        $this->postJson('/api/v1/tenants/'.$tenant->getKey().'/invitations', [
            'email' => 'sneaky@example.test',
            'role' => 'platform_super_admin',
        ])->assertStatus(422)->assertJsonValidationErrors('role');
    }

    private function membershipId(string $email, string $tenantId): string
    {
        return (string) TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->join('users', 'users.id', '=', 'tenant_memberships.user_id')
            ->where('tenant_memberships.tenant_id', $tenantId)
            ->where('users.email', $email)
            ->value('tenant_memberships.id');
    }
}

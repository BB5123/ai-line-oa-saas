<?php

namespace Tests\Feature;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Enums\RoleKey;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Scopes\TenantScope;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Authentication endpoints: allow and deny paths (Stage 0 §7).
 */
final class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function register_creates_a_user_a_tenant_and_an_owner_membership(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'password' => 'correct-horse-battery',
            'tenant_name' => 'Analytical Engines',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.user.email', 'ada@example.test')
            ->assertJsonPath('data.tenant.name', 'Analytical Engines')
            ->assertJsonStructure(['data' => ['token']]);

        $tenant = Tenant::query()->where('name', 'Analytical Engines')->firstOrFail();
        $membership = TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->where('tenant_id', $tenant->getKey())
            ->firstOrFail();

        $this->assertSame(RoleKey::Owner->value, $membership->role->key);
        $this->assertSame(MembershipStatus::Active, $membership->status);
    }

    #[Test]
    public function register_rejects_a_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taken@example.test']);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada',
            'email' => 'taken@example.test',
            'password' => 'correct-horse-battery',
            'tenant_name' => 'Analytical Engines',
        ])->assertStatus(422)->assertJsonValidationErrors('email');
    }

    #[Test]
    public function register_rejects_a_weak_password(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada',
            'email' => 'ada@example.test',
            'password' => 'short',
            'tenant_name' => 'Analytical Engines',
        ])->assertStatus(422)->assertJsonValidationErrors('password');
    }

    #[Test]
    public function login_returns_a_token_and_updates_last_login(): void
    {
        $user = User::factory()->create([
            'email' => 'grace@example.test',
            'password' => 'correct-horse-battery',
            'last_login_at' => null,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'grace@example.test',
            'password' => 'correct-horse-battery',
        ])->assertOk()->assertJsonStructure(['data' => ['token', 'user']]);

        $this->assertNotNull($user->fresh()?->last_login_at);
    }

    #[Test]
    public function login_with_a_wrong_password_is_rejected_without_a_token(): void
    {
        User::factory()->create([
            'email' => 'grace@example.test',
            'password' => 'correct-horse-battery',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'grace@example.test',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422);
        $this->assertArrayNotHasKey('token', $response->json('data') ?? []);
    }

    #[Test]
    public function login_does_not_disclose_whether_the_account_exists(): void
    {
        $unknown = $this->postJson('/api/v1/auth/login', [
            'email' => 'nobody@example.test',
            'password' => 'whatever-goes-here',
        ]);

        $user = User::factory()->create([
            'email' => 'grace@example.test',
            'password' => 'correct-horse-battery',
        ]);

        $wrong = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'whatever-goes-here',
        ]);

        $this->assertSame($unknown->status(), $wrong->status());
        $this->assertSame($unknown->json('errors'), $wrong->json('errors'));
    }

    #[Test]
    public function logout_revokes_the_current_token(): void
    {
        User::factory()->create([
            'password' => 'correct-horse-battery',
            'email' => 'grace@example.test',
        ]);

        $token = $this->postJson('/api/v1/auth/login', [
            'email' => 'grace@example.test',
            'password' => 'correct-horse-battery',
        ])->json('data.token');

        $this->assertSame(1, DB::table('personal_access_tokens')->count());

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/auth/logout')
            ->assertNoContent();

        // The credential is gone from the store, so it cannot be replayed.
        $this->assertSame(0, DB::table('personal_access_tokens')->count());
    }

    #[Test]
    public function logout_requires_authentication(): void
    {
        $this->postJson('/api/v1/auth/logout')->assertUnauthorized();
    }

    #[Test]
    public function a_registered_owner_sees_their_tenant_and_permissions_on_me(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'password' => 'correct-horse-battery',
            'tenant_name' => 'Analytical Engines',
        ]);

        $token = $response->json('data.token');
        $tenantId = $response->json('data.tenant.id');

        $me = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.active_tenant_id', $tenantId);

        $permissions = $me->json('data.permissions');

        $this->assertContains('tenant.settings.update', $permissions);
        $this->assertNotContains('conversation.inspect_sensitive', $permissions);
    }

    #[Test]
    public function seeding_did_not_create_demo_data_in_the_testing_environment(): void
    {
        $this->assertSame(0, DB::table('tenants')->count());
    }
}

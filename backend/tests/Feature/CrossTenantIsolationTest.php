<?php

namespace Tests\Feature;

use App\Domain\Authorization\AuthorizationService;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Jobs\Middleware\SetTenantContext;
use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Scopes\TenantScope;
use App\Exceptions\MissingTenantContext;
use App\Support\TenantContext;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\BuildsTenancy;
use Tests\Support\SampleTenantJob;
use Tests\TestCase;

/**
 * Cross-tenant negative tests required by DAB-1.0 §7.
 *
 * Covered here: CT-01, CT-02, CT-03, CT-10, CT-11.
 * CT-04..CT-09 and CT-12 depend on capabilities that are deferred (RAG, exports, support
 * grants, AI context); they cannot be satisfied in Stage 0 and are tracked as release gates.
 */
final class CrossTenantIsolationTest extends TestCase
{
    use BuildsTenancy, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function ct_01_a_known_foreign_uuid_cannot_be_read_updated_or_deleted(): void
    {
        $mine = $this->makeTenant('Mine');
        $theirs = $this->makeTenant('Theirs');

        $intruder = $this->member($mine, 'owner');
        $victimMembership = $this->memberOf($theirs, 'viewer');

        Sanctum::actingAs($intruder);

        $this->getJson('/api/v1/tenants/'.$theirs->getKey())->assertForbidden();
        $this->patchJson('/api/v1/tenants/'.$theirs->getKey(), ['name' => 'Hijacked'])->assertForbidden();
        $this->deleteJson('/api/v1/tenants/'.$theirs->getKey().'/members/'.$victimMembership->getKey())
            ->assertForbidden();

        // No side effect whatsoever.
        $this->assertSame('Theirs', $theirs->fresh()?->name);
        $this->assertNotNull($victimMembership->fresh()?->getKey());
        $this->assertSame('active', $victimMembership->fresh()?->status->value);
    }

    #[Test]
    public function ct_02_a_nested_parent_mismatch_is_not_found(): void
    {
        $mine = $this->makeTenant('Mine');
        $theirs = $this->makeTenant('Theirs');

        $intruder = $this->member($mine, 'owner');
        $foreignMember = $this->memberOf($theirs, 'agent');

        Sanctum::actingAs($intruder);

        // The membership exists, but not under the tenant in the URL: 404, never 403,
        // so the id's existence is not disclosed.
        $this->patchJson(
            '/api/v1/tenants/'.$mine->getKey().'/members/'.$foreignMember->getKey(),
            ['role' => 'owner'],
        )->assertNotFound();

        $this->assertSame('agent', $foreignMember->fresh()?->role?->key);
    }

    #[Test]
    public function ct_03_a_job_with_a_missing_or_invalid_tenant_context_is_rejected(): void
    {
        $tenant = $this->makeTenant();
        $this->member($tenant, 'owner');
        $this->memberOf($tenant, 'viewer');

        $middleware = app(SetTenantContext::class);

        $count = $middleware->handle(
            new SampleTenantJob($tenant->getKey()),
            fn (SampleTenantJob $job): int => $job->handle(),
        );

        $this->assertSame(2, $count);
        $this->assertFalse(app(TenantContext::class)->has(), 'the job must not leak its context');

        $this->expectException(\RuntimeException::class);
        $middleware->handle(new SampleTenantJob('018f0000-0000-7000-8000-0000000000ff'), fn () => null);
    }

    #[Test]
    public function ct_03_a_job_for_an_inactive_tenant_is_rejected(): void
    {
        $tenant = $this->makeTenant();
        $tenant->update(['status' => TenantStatus::Suspended]);

        $this->expectException(\RuntimeException::class);

        app(SetTenantContext::class)->handle(new SampleTenantJob($tenant->getKey()), fn () => null);
    }

    #[Test]
    public function ct_03_a_job_without_tenant_support_cannot_touch_tenant_data(): void
    {
        $this->expectException(MissingTenantContext::class);

        // No TenantAware, no context: the global scope refuses the query.
        (new class
        {
            public function handle(): int
            {
                return TenantMembership::query()->count();
            }
        })->handle();
    }

    #[Test]
    public function ct_10_a_tenant_role_cannot_perform_a_platform_action(): void
    {
        $tenant = $this->makeTenant();
        $owner = $this->member($tenant, 'owner');

        Sanctum::actingAs($owner);

        $service = app(AuthorizationService::class);

        $this->assertFalse($service->canPlatform($owner, 'platform.tenant.view'));
        $this->assertFalse($service->canPlatform($owner, 'platform.billing.refund.approve'));

        // A tenant role also cannot reach a tenant permission through the platform path.
        $this->assertFalse($service->canPlatform($owner, 'tenant.member.view'));
    }

    #[Test]
    public function ct_11_list_and_count_endpoints_never_leak_another_tenant(): void
    {
        $mine = $this->makeTenant('Mine');
        $theirs = $this->makeTenant('Theirs');

        $me = $this->member($mine, 'owner');
        $this->member($theirs, 'owner');
        $this->member($theirs, 'agent');

        Sanctum::actingAs($me);

        $tenants = $this->getJson('/api/v1/tenants')->assertOk()->json('data');
        $this->assertCount(1, $tenants);
        $this->assertSame($mine->getKey(), $tenants[0]['id']);

        $members = $this->getJson('/api/v1/tenants/'.$mine->getKey().'/members')->assertOk()->json('data');
        $this->assertCount(1, $members);
    }

    #[Test]
    public function a_tenant_scoped_query_is_fail_closed_without_a_context(): void
    {
        $tenant = $this->makeTenant();
        $this->member($tenant, 'owner');

        $this->assertGreaterThan(
            0,
            TenantMembership::query()
                ->withoutGlobalScope(TenantScope::class)
                ->count(),
        );

        $this->expectException(MissingTenantContext::class);

        TenantMembership::query()->count();
    }
}

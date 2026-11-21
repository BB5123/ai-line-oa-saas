<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Operational endpoints (Stage 0 §8).
 */
final class HealthApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    #[Test]
    public function liveness_does_not_touch_dependencies(): void
    {
        $this->getJson('/health/live')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('service', 'ai-line-oa-saas-api');
    }

    #[Test]
    public function readiness_reports_every_dependency(): void
    {
        $this->getJson('/health/ready')
            ->assertOk()
            ->assertJsonPath('status', 'ready')
            ->assertJsonPath('checks.database', true)
            ->assertJsonPath('checks.redis', true);
    }

    #[Test]
    public function metrics_expose_aggregates_only(): void
    {
        $response = $this->get('/metrics')->assertOk();

        $body = $response->getContent();

        $this->assertIsString($body);
        $this->assertStringContainsString('ailineoa_up 1', $body);
        $this->assertStringContainsString('ailineoa_permissions_total 57', $body);
        $this->assertStringContainsString('ailineoa_roles_total 9', $body);
        $this->assertStringContainsString('ailineoa_dependency_up{dependency="database"} 1', $body);

        // No tenant identifiers or customer data in a metrics surface.
        $this->assertStringNotContainsString('tenant_id', $body);
    }

    #[Test]
    public function metrics_are_forbidden_outside_a_local_environment_without_a_platform_key(): void
    {
        $this->app['env'] = 'production';

        $this->get('/metrics')->assertForbidden();
    }
}

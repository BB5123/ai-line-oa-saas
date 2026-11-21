<?php

namespace Tests\Feature;

use App\Domain\Audit\AuditRecorder;
use App\Domain\Audit\AuditSink;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Models\Tenant;
use App\Support\Redactor;
use App\Support\RequestContext;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\Support\FakeAuditSink;
use Tests\TestCase;

/**
 * Audit foundation: redaction, correlation and the deliberate absence of an audit table.
 */
final class AuditTest extends TestCase
{
    use RefreshDatabase;

    private FakeAuditSink $sink;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sink = new FakeAuditSink;
        $this->app->instance(AuditSink::class, $this->sink);
    }

    #[Test]
    public function there_is_no_audit_logs_table_in_stage_0(): void
    {
        // D12 Compliance/Audit is deferred; schema for deferred domains is forbidden.
        $this->assertFalse(Schema::hasTable('audit_logs'));
    }

    #[Test]
    public function secrets_are_redacted_before_reaching_the_sink(): void
    {
        $this->recorder()->log('line.channel.rotated', [
            'channel_access_token' => 'super-secret-token',
            'password' => 'hunter2',
            'nested' => [
                'api_key' => 'k-123',
                'webhook_signature' => 'sig',
                'note' => 'safe value',
            ],
        ]);

        $event = $this->sink->last();

        $this->assertNotNull($event);
        $this->assertSame(Redactor::PLACEHOLDER, $event->metadata['channel_access_token']);
        $this->assertSame(Redactor::PLACEHOLDER, $event->metadata['password']);
        $this->assertSame(Redactor::PLACEHOLDER, $event->metadata['nested']['api_key']);
        $this->assertSame(Redactor::PLACEHOLDER, $event->metadata['nested']['webhook_signature']);
        $this->assertSame('safe value', $event->metadata['nested']['note']);
    }

    #[Test]
    public function the_event_carries_the_request_and_tenant_correlation(): void
    {
        app(RequestContext::class)->setId('req-12345678');

        $tenant = Tenant::factory()->create();
        app(TenantContext::class)->set($tenant);

        $this->recorder()->log('tenant.settings.updated', ['field' => 'name']);

        $event = $this->sink->last();

        $this->assertNotNull($event);
        $this->assertSame('req-12345678', $event->requestId);
        $this->assertSame($tenant->getKey(), $event->tenantId);
    }

    #[Test]
    public function the_actor_is_captured_from_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->recorder()->log('auth.login');

        $event = $this->sink->last();

        $this->assertNotNull($event);
        $this->assertSame($user->getKey(), $event->actorUserId);
    }

    #[Test]
    public function a_subject_can_be_recorded_and_the_payload_is_serialisable(): void
    {
        $this->recorder()->log('membership.invited', ['role' => 'agent'], 'tenant_membership', 'sub-1');

        $event = $this->sink->last();

        $this->assertNotNull($event);
        $this->assertSame('tenant_membership', $event->subjectType);
        $this->assertSame('sub-1', $event->subjectId);
        $this->assertSame('membership.invited', $event->toArray()['action']);
    }

    #[Test]
    public function sensitive_keys_are_detected_case_insensitively(): void
    {
        $this->assertTrue(Redactor::isSensitiveKey('Authorization'));
        $this->assertTrue(Redactor::isSensitiveKey('CHANNEL_ACCESS_TOKEN'));
        $this->assertTrue(Redactor::isSensitiveKey('client_secret'));
        $this->assertFalse(Redactor::isSensitiveKey('company_name'));
    }

    private function recorder(): AuditRecorder
    {
        return $this->app->make(AuditRecorder::class);
    }
}

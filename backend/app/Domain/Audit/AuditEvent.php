<?php

namespace App\Domain\Audit;

use DateTimeImmutable;

/**
 * An audit event as an immutable value object.
 *
 * There is deliberately no audit_logs table in Stage 0: the D12 Compliance/Audit domain is
 * deferred (DB-1.0 §4.2) and guardrail 0.2 forbids schema for deferred domains. Persistence is
 * therefore behind AuditSink, so Stage 5 can add a durable store without changing call sites.
 */
final readonly class AuditEvent
{
    /**
     * @param  array<string, mixed>  $metadata  already redacted
     */
    public function __construct(
        public string $action,
        public ?string $actorUserId,
        public ?string $tenantId,
        public ?string $subjectType,
        public ?string $subjectId,
        public array $metadata,
        public ?string $requestId,
        public DateTimeImmutable $occurredAt,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'action' => $this->action,
            'actor_user_id' => $this->actorUserId,
            'tenant_id' => $this->tenantId,
            'subject_type' => $this->subjectType,
            'subject_id' => $this->subjectId,
            'metadata' => $this->metadata,
            'request_id' => $this->requestId,
            'occurred_at' => $this->occurredAt->format(DATE_ATOM),
        ];
    }
}

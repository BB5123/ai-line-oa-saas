<?php

namespace App\Domain\Audit;

use App\Domain\Identity\Models\User;
use App\Support\Redactor;
use App\Support\RequestContext;
use App\Support\TenantContext;
use DateTimeImmutable;
use Illuminate\Support\Facades\Auth;

/**
 * Single entry point for recording audit events.
 *
 * Enforces redaction and fills the actor / tenant / request correlation automatically, so a
 * caller cannot accidentally persist a secret or an untraceable record (PB-1.0 §2.7, TI-09).
 */
final class AuditRecorder
{
    public function __construct(
        private readonly AuditSink $sink,
        private readonly TenantContext $tenantContext,
        private readonly RequestContext $requestContext,
    ) {}

    /**
     * @param  array<string, mixed>  $metadata
     */
    public function log(
        string $action,
        array $metadata = [],
        ?string $subjectType = null,
        ?string $subjectId = null,
        ?User $actor = null,
    ): void {
        $actor ??= $this->currentUser();

        $this->sink->record(new AuditEvent(
            action: $action,
            actorUserId: $actor === null ? null : (string) $actor->getKey(),
            tenantId: $this->tenantContext->id(),
            subjectType: $subjectType,
            subjectId: $subjectId,
            metadata: Redactor::redact($metadata),
            requestId: $this->requestContext->id(),
            occurredAt: new DateTimeImmutable,
        ));
    }

    public function record(AuditEvent $event): void
    {
        $this->sink->record($event);
    }

    private function currentUser(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }
}

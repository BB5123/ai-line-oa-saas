<?php

namespace App\Domain\Audit;

/**
 * Discards audit events. Used in tests and for environments where audit is explicitly off.
 */
final class NullAuditSink implements AuditSink
{
    public function record(AuditEvent $event): void
    {
        // intentionally empty
    }
}

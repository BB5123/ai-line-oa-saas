<?php

namespace App\Domain\Audit;

/**
 * Destination for audit events.
 *
 * Stage 0 ships a log sink only. A durable store can be added in Stage 5 once D12 fixes the
 * audit entity and its retention policy (DEC-STAGE0-02).
 */
interface AuditSink
{
    public function record(AuditEvent $event): void;
}

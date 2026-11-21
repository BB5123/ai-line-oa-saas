<?php

namespace App\Domain\Audit;

use Illuminate\Support\Facades\Log;

/**
 * Writes audit events as single-line JSON to the dedicated `audit` log channel.
 *
 * Metadata is redacted by AuditRecorder before it reaches this sink, and redacted again here
 * as defence in depth (TI-09).
 */
final class LogAuditSink implements AuditSink
{
    public function record(AuditEvent $event): void
    {
        Log::channel('audit')->info('audit', $event->toArray());
    }
}

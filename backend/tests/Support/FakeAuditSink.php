<?php

namespace Tests\Support;

use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditSink;

/**
 * Records audit events in memory so tests can assert on them.
 */
final class FakeAuditSink implements AuditSink
{
    /**
     * @var list<AuditEvent>
     */
    public array $events = [];

    public function record(AuditEvent $event): void
    {
        $this->events[] = $event;
    }

    public function last(): ?AuditEvent
    {
        return $this->events === [] ? null : $this->events[array_key_last($this->events)];
    }
}

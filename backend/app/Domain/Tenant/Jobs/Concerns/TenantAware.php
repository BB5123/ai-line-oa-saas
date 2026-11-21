<?php

namespace App\Domain\Tenant\Jobs\Concerns;

/**
 * A job that must run inside a tenant context (TI-03).
 *
 * The tenant id travels in the payload; the middleware re-verifies it before the handler
 * runs, so a tampered or missing id is rejected instead of processing the wrong tenant's data.
 */
interface TenantAware
{
    public function tenantId(): string;
}

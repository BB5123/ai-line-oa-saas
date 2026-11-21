<?php

namespace Tests\Support;

use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Jobs\Concerns\TenantAware;

/**
 * Stand-in for a real tenant-scoped job: its handler touches tenant data.
 */
final class SampleTenantJob implements TenantAware
{
    public function __construct(private readonly string $tenantId) {}

    public function tenantId(): string
    {
        return $this->tenantId;
    }

    public function handle(): int
    {
        return TenantMembership::query()->count();
    }
}

<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown whenever tenant-owned data is touched without a server-resolved tenant context.
 *
 * This is the fail-closed half of TI-01 (tenant context comes from authentication and
 * membership, never from a request body or query string) and TI-02 (nested resources must
 * always re-check their parent chain).
 */
final class MissingTenantContext extends RuntimeException
{
    public static function forModel(string $model): self
    {
        return new self(sprintf(
            'No tenant context is active; refusing to query or write [%s]. '
            .'Resolve the tenant from the authenticated membership first (TI-01).',
            $model,
        ));
    }
}

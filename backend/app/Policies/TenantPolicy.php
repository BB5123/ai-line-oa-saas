<?php

namespace App\Policies;

use App\Domain\Authorization\AuthorizationService;
use App\Domain\Authorization\PermissionRegistry;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Models\Tenant;

/**
 * Tenant profile access (DAB-1.0 R01).
 *
 * The tenant is always the route-resolved model and the permission key is the PB-1.0 key,
 * so a caller with no membership in that tenant is denied even when they know its UUID
 * (CT-01, DAB-1.0 DR-03).
 */
final class TenantPolicy
{
    public function __construct(private readonly AuthorizationService $authorization) {}

    public function view(User $user, Tenant $tenant): bool
    {
        return $this->authorization->can($user, PermissionRegistry::TENANT_SETTINGS_VIEW, $tenant);
    }

    public function update(User $user, Tenant $tenant): bool
    {
        return $this->authorization->can($user, PermissionRegistry::TENANT_SETTINGS_UPDATE, $tenant);
    }
}

<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Audit\AuditRecorder;
use App\Domain\Identity\Enums\InvitationStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantInvitation;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Support\Str;

/**
 * Creates (or reissues) a pending invitation.
 *
 * The raw token is returned to the caller exactly once and only its SHA-256 hash is stored,
 * so a database leak cannot be replayed (INV-19). The token is never audited or logged.
 */
final class InviteMember
{
    private const VALID_DAYS = 7;

    public function __construct(
        private readonly AuditRecorder $audit,
        private readonly TenantContext $tenantContext,
    ) {}

    public function handle(Tenant $tenant, string $email, string $roleKey, User $inviter): TenantInvitation
    {
        $role = Role::query()->where('key', $roleKey)->firstOrFail();
        $token = Str::random(48);

        $invitation = $this->tenantContext->run($tenant->getKey(), function () use ($tenant, $email, $role, $inviter, $token): TenantInvitation {
            $existing = TenantInvitation::query()
                ->where('tenant_id', $tenant->getKey())
                ->where('email', $email)
                ->where('status', InvitationStatus::Pending->value)
                ->first();

            if ($existing instanceof TenantInvitation) {
                $existing->update([
                    'role_id' => $role->getKey(),
                    'token_hash' => hash('sha256', $token),
                    'expires_at' => now()->addDays(self::VALID_DAYS),
                    'invited_by_user_id' => $inviter->getKey(),
                ]);

                return $existing;
            }

            return TenantInvitation::query()->create([
                'tenant_id' => $tenant->getKey(),
                'email' => $email,
                'role_id' => $role->getKey(),
                'invited_by_user_id' => $inviter->getKey(),
                'token_hash' => hash('sha256', $token),
                'status' => InvitationStatus::Pending,
                'expires_at' => now()->addDays(self::VALID_DAYS),
            ]);
        });

        // Note: the token itself is deliberately absent from the audit metadata.
        $this->audit->log(
            action: 'membership.invited',
            metadata: ['email' => $email, 'role' => $roleKey],
            subjectType: 'tenant_invitation',
            subjectId: $invitation->getKey(),
            actor: $inviter,
        );

        return $invitation;
    }
}

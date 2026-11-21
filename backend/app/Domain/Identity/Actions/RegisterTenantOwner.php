<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Audit\AuditRecorder;
use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Enums\RoleKey;
use App\Domain\Identity\Enums\UserStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Creates a user, their first tenant and the owner membership in one transaction.
 *
 * The owner role is the only role granted at registration: a new tenant has exactly one
 * member, and A-01 keeps that a single role_id (no role join table).
 */
final class RegisterTenantOwner
{
    public function __construct(
        private readonly AuditRecorder $audit,
        private readonly TenantContext $tenantContext,
    ) {}

    /**
     * @return array{0: User, 1: Tenant}
     */
    public function handle(string $name, string $email, string $password, string $tenantName): array
    {
        return DB::transaction(function () use ($name, $email, $password, $tenantName): array {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'status' => UserStatus::Active,
            ]);

            $tenant = Tenant::query()->create([
                'name' => $tenantName,
                'slug' => $this->uniqueSlug($tenantName),
                'status' => TenantStatus::Active,
            ]);

            $ownerRole = Role::query()->where('key', RoleKey::Owner->value)->firstOrFail();

            $this->tenantContext->run($tenant->getKey(), function () use ($tenant, $user, $ownerRole): void {
                TenantMembership::query()->create([
                    'tenant_id' => $tenant->getKey(),
                    'user_id' => $user->getKey(),
                    'role_id' => $ownerRole->getKey(),
                    'status' => MembershipStatus::Active,
                    'joined_at' => now(),
                ]);
            });

            $this->audit->log(
                action: 'tenant.registered',
                metadata: ['tenant_name' => $tenant->name],
                subjectType: 'tenant',
                subjectId: $tenant->getKey(),
                actor: $user,
            );

            return [$user, $tenant];
        });
    }

    private function uniqueSlug(string $tenantName): string
    {
        $base = Str::slug($tenantName);
        $base = $base === '' ? 'tenant' : substr($base, 0, 48);

        $slug = $base;
        $attempt = 0;

        while (Tenant::query()->where('slug', $slug)->exists()) {
            $attempt++;
            $slug = substr($base, 0, 47).'-'.$attempt;
        }

        return $slug;
    }
}

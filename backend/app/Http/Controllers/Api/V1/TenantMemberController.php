<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditRecorder;
use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Enums\RoleKey;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Models\Tenant;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMembershipRoleRequest;
use App\Http\Resources\MembershipResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class TenantMemberController extends Controller
{
    public function index(Tenant $tenant): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', [TenantMembership::class, $tenant]);

        // TenantScope constrains this to the resolved tenant, so a member of another tenant
        // can never appear in the list (CT-11).
        $memberships = TenantMembership::query()
            ->with(['user', 'role'])
            ->orderBy('created_at')
            ->get();

        return MembershipResource::collection($memberships);
    }

    public function update(
        UpdateMembershipRoleRequest $request,
        Tenant $tenant,
        string $membership,
        AuditRecorder $audit,
    ): MembershipResource {
        $model = $this->resolveMembership($membership);

        Gate::authorize('update', $model);

        /** @var array{role: string} $data */
        $data = $request->validated();

        // Only an owner may promote someone to owner: prevents privilege escalation by an
        // admin through the role-assignment path (PB-1.0 §8 SoD).
        if ($data['role'] === RoleKey::Owner->value) {
            Gate::authorize('assignOwner', [TenantMembership::class, $tenant]);
        }

        $role = Role::query()->where('key', $data['role'])->firstOrFail();
        $previous = $model->role?->key;

        $model->update(['role_id' => $role->getKey()]);
        $model->load(['user', 'role']);

        $audit->log(
            action: 'membership.role_changed',
            metadata: ['from' => $previous, 'to' => $data['role']],
            subjectType: 'tenant_membership',
            subjectId: $model->getKey(),
        );

        return new MembershipResource($model);
    }

    public function destroy(Tenant $tenant, string $membership, AuditRecorder $audit): Response
    {
        $model = $this->resolveMembership($membership);

        Gate::authorize('delete', $model);

        $model->update([
            'status' => MembershipStatus::Revoked,
            'revoked_at' => now(),
        ]);

        $audit->log(
            action: 'membership.revoked',
            metadata: ['user_id' => $model->user_id],
            subjectType: 'tenant_membership',
            subjectId: $model->getKey(),
        );

        return response()->noContent();
    }

    /**
     * Resolved through the tenant global scope: a membership id from another tenant is a 404,
     * never a 403, so its existence is not disclosed (CT-01).
     */
    private function resolveMembership(string $membershipId): TenantMembership
    {
        return TenantMembership::query()->with(['user', 'role'])->findOrFail($membershipId);
    }
}

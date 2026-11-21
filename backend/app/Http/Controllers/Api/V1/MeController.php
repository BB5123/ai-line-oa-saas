<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Authorization\RoleMatrix;
use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Scopes\TenantScope;
use App\Http\Controllers\Controller;
use App\Http\Resources\MembershipResource;
use App\Http\Resources\UserResource;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class MeController extends Controller
{
    public function __invoke(Request $request, TenantContext $tenantContext): JsonResponse
    {
        $user = $request->user();

        // Deliberate cross-tenant read of the caller's OWN memberships: this is the identity
        // endpoint, so listing them is exactly what is being asked for (and only their own).
        $memberships = TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->where('user_id', $user->getKey())
            ->where('status', MembershipStatus::Active->value)
            ->with(['tenant', 'role'])
            ->get();

        $activeTenant = $tenantContext->tenant();

        $permissions = [];

        if ($activeTenant !== null) {
            $membership = $memberships->firstWhere('tenant_id', $activeTenant->getKey());

            if ($membership?->role !== null) {
                $permissions = RoleMatrix::grantedKeys($membership->role->key);
            }
        }

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'active_tenant_id' => $activeTenant?->getKey(),
                'permissions' => $permissions,
                'memberships' => MembershipResource::collection($memberships),
            ],
        ]);
    }
}

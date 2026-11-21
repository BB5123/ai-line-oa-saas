<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Identity\Actions\InviteMember;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Models\Tenant;
use App\Http\Controllers\Controller;
use App\Http\Requests\InviteMemberRequest;
use App\Http\Resources\InvitationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class TenantInvitationController extends Controller
{
    public function store(InviteMemberRequest $request, Tenant $tenant, InviteMember $invite): JsonResponse
    {
        Gate::authorize('invite', [TenantMembership::class, $tenant]);

        /** @var array{email: string, role: string} $data */
        $data = $request->validated();

        // Only an owner may invite another owner (no admin-driven privilege escalation).
        if ($data['role'] === 'owner') {
            Gate::authorize('assignOwner', [TenantMembership::class, $tenant]);
        }

        $invitation = $invite->handle($tenant, $data['email'], $data['role'], $request->user());

        $invitation->load('role');

        return response()->json(
            ['data' => new InvitationResource($invitation)],
            Response::HTTP_CREATED,
        );
    }
}

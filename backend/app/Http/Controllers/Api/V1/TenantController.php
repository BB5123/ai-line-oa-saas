<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Audit\AuditRecorder;
use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Scopes\TenantScope;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateTenantRequest;
use App\Http\Resources\TenantResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class TenantController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $tenantIds = TenantMembership::query()
            ->withoutGlobalScope(TenantScope::class)
            ->where('user_id', $user->getKey())
            ->where('status', MembershipStatus::Active->value)
            ->pluck('tenant_id');

        $tenants = Tenant::query()
            ->whereIn('id', $tenantIds)
            ->orderBy('name')
            ->get();

        return TenantResource::collection($tenants);
    }

    public function show(Tenant $tenant): TenantResource
    {
        $this->authorize('view', $tenant);

        return new TenantResource($tenant);
    }

    public function update(UpdateTenantRequest $request, Tenant $tenant, AuditRecorder $audit): TenantResource
    {
        $this->authorize('update', $tenant);

        /** @var array{name?: string} $data */
        $data = $request->validated();

        if (isset($data['name'])) {
            $tenant->update(['name' => $data['name']]);
        }

        $audit->log(
            action: 'tenant.settings.updated',
            metadata: ['fields' => array_keys($data)],
            subjectType: 'tenant',
            subjectId: $tenant->getKey(),
        );

        return new TenantResource($tenant);
    }
}

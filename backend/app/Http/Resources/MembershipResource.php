<?php

namespace App\Http\Resources;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $tenant_id
 * @property MembershipStatus|null $status
 * @property Carbon|null $joined_at
 * @property User|null $user
 * @property Role|null $role
 *
 * @mixin TenantMembership
 */
final class MembershipResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'user' => $this->whenLoaded('user', fn (): array => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),
            'role' => $this->whenLoaded('role', fn (): ?string => $this->role?->key),
            'status' => $this->status?->value,
            'joined_at' => $this->joined_at?->toIso8601String(),
        ];
    }
}

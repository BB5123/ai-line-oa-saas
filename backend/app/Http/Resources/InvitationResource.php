<?php

namespace App\Http\Resources;

use App\Domain\Identity\Enums\InvitationStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantInvitation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $email
 * @property InvitationStatus|null $status
 * @property Carbon|null $expires_at
 * @property Role|null $role
 *
 * @mixin TenantInvitation
 */
final class InvitationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'role' => $this->whenLoaded('role', fn (): ?string => $this->role?->key),
            'status' => $this->status?->value,
            'expires_at' => $this->expires_at?->toIso8601String(),
        ];
    }
}

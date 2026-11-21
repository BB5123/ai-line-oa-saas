<?php

namespace App\Http\Requests;

use App\Domain\Identity\Enums\RoleKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class InviteMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Only tenant-area roles can be invited; platform roles are never tenant-assignable
     * (PB-1.0 §3, DAB-1.0 DR-10).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $tenantRoles = array_values(array_map(
            static fn (RoleKey $role): string => $role->value,
            array_filter(RoleKey::cases(), static fn (RoleKey $role): bool => $role->isTenantRole()),
        ));

        return [
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'role' => ['required', 'string', Rule::in($tenantRoles)],
        ];
    }
}

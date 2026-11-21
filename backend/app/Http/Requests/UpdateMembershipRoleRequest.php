<?php

namespace App\Http\Requests;

use App\Domain\Identity\Enums\RoleKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateMembershipRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $tenantRoles = array_values(array_map(
            static fn (RoleKey $role): string => $role->value,
            array_filter(RoleKey::cases(), static fn (RoleKey $role): bool => $role->isTenantRole()),
        ));

        return [
            'role' => ['required', 'string', Rule::in($tenantRoles)],
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Domain\Authorization\RoleMatrix;
use App\Domain\Identity\Models\Permission;
use App\Domain\Identity\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Only Y and S cells are granted. C and J are never default grants.
     */
    public function run(): void
    {
        foreach (RoleMatrix::roleKeys() as $roleKey) {
            $role = Role::query()->where('key', $roleKey)->firstOrFail();

            $permissionIds = Permission::query()
                ->whereIn('key', RoleMatrix::grantedKeys($roleKey))
                ->pluck('id')
                ->all();

            $role->permissions()->sync($permissionIds);
        }
    }
}

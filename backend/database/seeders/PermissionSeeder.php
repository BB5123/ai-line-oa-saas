<?php

namespace Database\Seeders;

use App\Domain\Authorization\PermissionRegistry;
use App\Domain\Identity\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PermissionRegistry::all() as $key => $definition) {
            Permission::query()->updateOrCreate(
                ['key' => $key],
                [
                    'area' => $definition['area'],
                    'scope' => $definition['scope'],
                    'description' => $key,
                ],
            );
        }

        Permission::query()->whereNotIn('key', PermissionRegistry::keys())->delete();
    }
}

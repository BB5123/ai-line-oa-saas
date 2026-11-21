<?php

namespace Database\Seeders;

use App\Domain\Identity\Enums\RoleKey;
use App\Domain\Identity\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * @var array<string, string>
     */
    private const NAMES = [
        'owner' => 'Owner',
        'tenant_admin' => 'Tenant Admin',
        'bot_manager' => 'Bot Manager',
        'agent' => 'Agent',
        'viewer' => 'Viewer',
        'platform_super_admin' => 'Platform Super Admin',
        'platform_operations' => 'Platform Operations',
        'platform_finance' => 'Platform Finance',
        'platform_support' => 'Platform Support',
    ];

    public function run(): void
    {
        foreach (RoleKey::cases() as $role) {
            Role::query()->updateOrCreate(
                ['key' => $role->value],
                [
                    'name' => self::NAMES[$role->value],
                    'area' => $role->area(),
                    'is_system' => true,
                    'description' => self::NAMES[$role->value].' role (PB-1.0)',
                ],
            );
        }
    }
}

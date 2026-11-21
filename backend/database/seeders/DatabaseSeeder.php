<?php

namespace Database\Seeders;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Enums\TenantStatus;
use App\Domain\Tenant\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Reference data (roles, permissions, role matrix) is seeded in every environment.
     * Demo data is created only in the local environment.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        if (app()->environment('local')) {
            $this->seedDemoData();
        }
    }

    private function seedDemoData(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password'],
        );

        $tenant = Tenant::query()->firstOrCreate(
            ['slug' => 'demo'],
            ['name' => 'Demo Tenant', 'status' => TenantStatus::Active],
        );

        // Tenant-owned models are guarded by the global TenantScope, which is fail-closed.
        // Seeding is a trusted context: enter the tenant explicitly for the write.
        app(TenantContext::class)->run($tenant->getKey(), function () use ($tenant, $user): void {
            TenantMembership::query()->firstOrCreate(
                ['tenant_id' => $tenant->getKey(), 'user_id' => $user->getKey()],
                [
                    'role_id' => Role::query()->where('key', 'owner')->firstOrFail()->getKey(),
                    'status' => MembershipStatus::Active,
                    'joined_at' => now(),
                ],
            );
        });
    }
}

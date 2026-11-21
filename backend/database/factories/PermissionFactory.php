<?php

namespace Database\Factories;

use App\Domain\Authorization\Enums\PermissionArea;
use App\Domain\Authorization\Enums\PermissionScope;
use App\Domain\Identity\Models\Permission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Permission>
 */
class PermissionFactory extends Factory
{
    protected $model = Permission::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => 'tenant.'.fake()->unique()->regexify('[a-z]{3,12}'),
            'area' => PermissionArea::Tenant,
            'scope' => PermissionScope::Tenant,
            'description' => fake()->sentence(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Domain\Identity\Enums\RoleArea;
use App\Domain\Identity\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    protected $model = Role::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->regexify('[a-z]{3,12}'),
            'name' => fake()->words(2, true),
            'area' => RoleArea::Tenant,
            'is_system' => true,
            'description' => fake()->sentence(),
        ];
    }

    public function platform(): static
    {
        return $this->state(fn (array $attributes) => [
            'area' => RoleArea::Platform,
        ]);
    }
}

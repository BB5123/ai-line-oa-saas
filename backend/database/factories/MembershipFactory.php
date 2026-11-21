<?php

namespace Database\Factories;

use App\Domain\Identity\Enums\MembershipStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantMembership;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TenantMembership>
 */
class MembershipFactory extends Factory
{
    protected $model = TenantMembership::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'user_id' => User::factory(),
            'role_id' => Role::factory(),
            'status' => MembershipStatus::Active,
            'joined_at' => now(),
            'revoked_at' => null,
        ];
    }

    public function invited(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MembershipStatus::Invited,
            'joined_at' => null,
        ]);
    }

    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MembershipStatus::Revoked,
            'revoked_at' => now(),
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Domain\Identity\Enums\InvitationStatus;
use App\Domain\Identity\Models\Role;
use App\Domain\Identity\Models\TenantInvitation;
use App\Domain\Identity\Models\User;
use App\Domain\Tenant\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TenantInvitation>
 */
class TenantInvitationFactory extends Factory
{
    protected $model = TenantInvitation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'email' => fake()->unique()->safeEmail(),
            'role_id' => Role::factory(),
            'invited_by_user_id' => User::factory(),
            'token_hash' => hash('sha256', Str::random(40)),
            'status' => InvitationStatus::Pending,
            'expires_at' => now()->addDays(7),
            'accepted_at' => null,
            'revoked_at' => null,
        ];
    }
}

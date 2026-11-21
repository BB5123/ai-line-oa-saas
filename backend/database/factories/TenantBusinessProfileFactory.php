<?php

namespace Database\Factories;

use App\Domain\Tenant\Models\Tenant;
use App\Domain\Tenant\Models\TenantBusinessProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TenantBusinessProfile>
 */
class TenantBusinessProfileFactory extends Factory
{
    protected $model = TenantBusinessProfile::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'legal_name' => fake()->company(),
            'tax_id' => fake()->numerify('#############'),
            'address_line1' => fake()->streetAddress(),
            'address_line2' => null,
            'city' => fake()->city(),
            'province' => fake()->state(),
            'postal_code' => fake()->postcode(),
            'country_code' => 'TH',
            'contact_email' => fake()->companyEmail(),
            'contact_phone' => fake()->phoneNumber(),
        ];
    }
}

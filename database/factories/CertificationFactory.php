<?php

namespace Database\Factories;

use App\Models\Certification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certification>
 */
class CertificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'issuer' => fake()->company(),
            'year' => fake()->numberBetween(2015, 2026),
            'credential_id' => fake()->bothify('??-#####'),
            'credential_url' => fake()->url(),
            'sort_order' => 0,
        ];
    }
}

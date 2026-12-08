<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Experience>
 */
class ExperienceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'position' => fake()->jobTitle(),
            'company' => fake()->company(),
            'location' => fake()->city(),
            'employment_type' => fake()->randomElement(Experience::EMPLOYMENT_TYPES),
            'start_date' => fake()->dateTimeBetween('-6 years', '-2 years'),
            'end_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'is_current' => false,
            'description' => implode(PHP_EOL, fake()->sentences(3)),
            'sort_order' => 0,
        ];
    }
}

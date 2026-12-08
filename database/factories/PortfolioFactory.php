<?php

namespace Database\Factories;

use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Portfolio>
 */
class PortfolioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $title = fake()->unique()->sentence(3),
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['Web App', 'Networking']),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'technologies' => ['Laravel', 'SQLite'],
            'demo_url' => fake()->url(),
            'repository_url' => null,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}

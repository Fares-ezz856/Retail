<?php

namespace Database\Factories;

use App\Models\Tool;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tool>
 */
class ToolFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => [
                'en' => fake()->word(),
                'ar' => fake()->word(),
            ],
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 100),
            'user_id' => \App\Models\User::factory(),
            'status' => 'active',
            'category_id' => \App\Models\Category::factory(),
            'location_lat' => fake()->latitude(),
            'location_lng' => fake()->longitude(),
            'amount' => fake()->numberBetween(1, 10),
        ];
    }
}

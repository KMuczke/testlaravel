<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recipe_name' => $this->faker->words(2, true),
            'calories' => fake()->numberBetween(200, 900),
            'protein' => fake()->randomFloat(2, 5, 60),
            'carbs' => fake()->randomFloat(2, 10, 120),
            'fats' => fake()->randomFloat(2, 5, 40),
            'weight' => fake()->numberBetween(100, 500),
            'created_at' => now(),
        ];
    }
}

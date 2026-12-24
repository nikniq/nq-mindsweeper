<?php

namespace Database\Factories;

use App\Models\AdventureScore;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdventureScore>
 */
class AdventureScoreFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'score' => fake()->numberBetween(100, 5000),
            'places' => fake()->numberBetween(1, 6),
            'explored' => fake()->numberBetween(50, 3000),
        ];
    }
}

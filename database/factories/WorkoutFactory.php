<?php

namespace Database\Factories;

use App\Models\Workout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Workout>
 */
class WorkoutFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'user_id' => 1, // Для вашего первого пользователя
        'date' => fake()->dateTimeBetween('-2 months', 'now'),
        'feeling' => fake()->numberBetween(3, 5),
    ];
}
}

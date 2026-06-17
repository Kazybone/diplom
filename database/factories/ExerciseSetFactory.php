<?php

namespace Database\Factories;

use App\Models\ExerciseSet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExerciseSet>
 */
class ExerciseSetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'workout_id' => \App\Models\Workout::factory(),
        'exercise_id' => fake()->numberBetween(1, 8),
        'weight' => fake()->randomElement([30, 40, 50, 60, 70]),
        'reps' => fake()->numberBetween(1, 12),
    ];
}
}

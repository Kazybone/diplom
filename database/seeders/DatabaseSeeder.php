<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $this->call(ExerciseSeeder::class);
    // Создаем 20 тренировок, в каждой по 3-5 упражнений
    \App\Models\Workout::factory(20)->create()->each(function ($workout) {
        \App\Models\ExerciseSet::factory(rand(3, 5))->create(['workout_id' => $workout->id]);
    });
}
}

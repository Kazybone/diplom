<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $exercises = [
        ['name' => 'Пронация (через пояс)', 'technique' => 'Верх', 'load_type' => 'Силовая'],
        ['name' => 'Натяжка на блоке', 'technique' => 'Верх', 'load_type' => 'Силовая'],
        ['name' => 'Отведение (вертикальное)', 'technique' => 'Верх', 'load_type' => 'Силовая'],
        ['name' => 'Супинация с гантелью', 'technique' => 'Крюк', 'load_type' => 'Силовая'],
        ['name' => 'Сгибание кисти (в крюке)', 'technique' => 'Крюк', 'load_type' => 'Силовая'],
        ['name' => 'Боковое давление (на столе)', 'technique' => 'В бок', 'load_type' => 'Силовая'],
        ['name' => 'Статика в углу (изометрия)', 'technique' => 'Общее', 'load_type' => 'Статическая'],
        ['name' => 'Сжимание эспандера', 'technique' => 'Общее', 'load_type' => 'Силовая'],
    ];

    foreach ($exercises as $ex) {
        \App\Models\Exercise::updateOrCreate(['name' => $ex['name']], $ex);
    }
}
}

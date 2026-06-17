<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = ['name', 'technique', 'load_type'];

    // Связь: у одного упражнения может быть много подходов в разных тренировках
    public function sets()
    {
        return $this->hasMany(ExerciseSet::class);
    }
}
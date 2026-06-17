<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use SoftDeletes;
class ExerciseSet extends Model
{
    // Указываем имя таблицы вручную, так как оно отличается от названия модели
    protected $table = 'sets';

    protected $fillable = ['workout_id', 'exercise_id', 'weight', 'reps', 'one_rm'];

    // Автоматический расчет 1ПМ при сохранении в базу
    protected static function booted()
    {
        static::creating(function ($set) {
            // Формула Эпли: Weight * (1 + Reps/30)
            if ($set->reps > 0) {
                $set->one_rm = $set->weight * (1 + $set->reps / 30);
            } else {
                $set->one_rm = $set->weight; // Если статика (0 повторов), 1ПМ равен весу
            }
        });
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function workout()
    {
        return $this->belongsTo(Workout::class);
    }
}
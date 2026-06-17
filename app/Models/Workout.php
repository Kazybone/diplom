<?php

namespace App\Models;
use SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    protected $fillable = ['user_id', 'date', 'feeling'];

    // Указываем, что поле date — это дата
    protected $casts = [
        'date' => 'date',
    ];

    // Связь: одна тренировка содержит много подходов
    public function sets()
    {
        return $this->hasMany(ExerciseSet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
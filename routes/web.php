<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 1. Главная страница (Лендинг)
Route::get('/', function () {
    return view('welcome');
});

// 2. Все внутренние страницы приложения (только для авторизованных)
Route::middleware(['auth'])->group(function () {
    
    // Дашборд
    Route::get('/dashboard', [AppController::class, 'dashboard'])->name('dashboard');
    
    // Журнал тренировок
    Route::get('/journal', [AppController::class, 'journal'])->name('journal');
    Route::get('/journal/create', [AppController::class, 'createWorkout'])->name('journal.create');
    Route::post('/journal/store', [AppController::class, 'storeWorkout'])->name('journal.store');
    
    // Соревнования
    Route::get('/competitions', [AppController::class, 'competitions'])->name('competitions');

    // Профиль (стандарт Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Подключаем маршруты авторизации (login, register и т.д.)
require __DIR__.'/auth.php';
Route::get('/competitions/create', [AppController::class, 'createCompetition'])->name('competitions.create');
Route::post('/competitions/store', [AppController::class, 'storeCompetition'])->name('competitions.store');
Route::get('/leaderboard', [AppController::class, 'leaderboard'])->name('leaderboard');
Route::get('/calculator', function() {
    return view('calculator');
})->name('calculator');
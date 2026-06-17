<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\ExerciseSet;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppController extends Controller
{
   public function dashboard()
{
    $userId = Auth::id();

    // 1. Личные рекорды (оставляем как было)
    $prs = DB::table('sets')
        ->join('workouts', 'sets.workout_id', '=', 'workouts.id')
        ->join('exercises', 'sets.exercise_id', '=', 'exercises.id')
        ->where('workouts.user_id', $userId)
        ->select('exercises.name', 'exercises.technique', DB::raw('MAX(weight) as max_weight'), DB::raw('MAX(one_rm) as max_one_rm'))
        ->groupBy('exercises.id', 'exercises.name', 'exercises.technique')
        ->get();

    // 2. Данные для графика объема (последние 10 тренировок)
    $volumeData = DB::table('sets')
        ->join('workouts', 'sets.workout_id', '=', 'workouts.id')
        ->where('workouts.user_id', $userId)
        ->select(DB::raw('DATE_FORMAT(workouts.date, "%d.%m") as date'), DB::raw('SUM(weight * reps) as total_volume'))
        ->groupBy('workouts.id', 'workouts.date')
        ->orderBy('workouts.date', 'asc')
        ->take(10)
        ->get();

    return view('dashboard', compact('prs', 'volumeData'));
}

    // ЖУРНАЛ (Список всех тренировок)
    public function journal()
    {
        $workouts = Workout::where('user_id', Auth::id())
            ->with('sets.exercise')
            ->latest('date')
            ->get();

        return view('journal', compact('workouts'));
    }

    // СТРАНИЦА СОЗДАНИЯ ТРЕНИРОВКИ (Форма)
    public function createWorkout()
    {
        $exercises = Exercise::all();
        // Если база пустая, создадим хотя бы одно упражнение, чтобы форма не была пустой
        if($exercises->isEmpty()) {
            Exercise::create(['name' => 'Пронация через пояс', 'technique' => 'Верх', 'load_type' => 'Силовая']);
            $exercises = Exercise::all();
        }
        return view('journal.create', compact('exercises'));
    }

    // СОХРАНЕНИЕ ТРЕНИРОВКИ
    public function storeWorkout(Request $request)
    {
        if (!$request->has('sets') || empty($request->sets)) {
            return back()->withErrors(['error' => 'Добавьте хотя бы одно упражнение!']);
        }

        $workout = Workout::create([
            'user_id' => Auth::id(),
            'date' => $request->date ?? now(),
            'feeling' => $request->feeling ?? 5,
        ]);

        foreach ($request->sets as $set) {
            if (!empty($set['exercise_id']) && !empty($set['weight'])) {
                $workout->sets()->create([
                    'exercise_id' => $set['exercise_id'],
                    'weight' => $set['weight'],
                    'reps' => $set['reps'] ?? 0,
                ]);
            }
        }

        return redirect()->route('journal')->with('swift_success', 'Данные успешно синхронизированы!');
    }

    // СПИСОК СОРЕВНОВАНИЙ
    public function competitions()
    {
        $comps = Competition::where('user_id', Auth::id())->latest('date')->get();
        return view('competitions', compact('comps'));
    }

    // СТРАНИЦА ДОБАВЛЕНИЯ ТУРНИРА (МЕТОД, КОТОРЫЙ ВЫДАВАЛ ОШИБКУ)
    public function createCompetition()
    {
        return view('competitions.create');
    }

    // СОХРАНЕНИЕ ТУРНИРА
    public function storeCompetition(Request $request)
    {
        Competition::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'place' => $request->place,
            'arm' => $request->arm,
            'category' => $request->category,
            'date' => $request->date,
        ]);

        return redirect()->route('competitions')->with('success', 'Турнир добавлен!');
    }
    public function leaderboard()
{
    // Получаем топ-5 атлетов для каждого упражнения
    $rankings = DB::table('sets')
        ->join('exercises', 'sets.exercise_id', '=', 'exercises.id')
        ->join('workouts', 'sets.workout_id', '=', 'workouts.id')
        ->join('users', 'workouts.user_id', '=', 'users.id')
        ->select(
            'users.name as user_name',
            'exercises.name as ex_name',
            'exercises.technique',
            DB::raw('MAX(sets.weight) as max_weight')
        )
        ->groupBy('users.id', 'user_name', 'exercises.id', 'ex_name', 'technique')
        ->orderBy('max_weight', 'desc')
        ->get()
        ->groupBy('ex_name'); // Группируем результаты по названию упражнения

    return view('leaderboard', compact('rankings'));
}
}

@extends('layouts.arm-stage')
@section('title', 'Лог Тренировок')
@laravelPWA
@section('content')
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#1f2a38">
<div class="space-y-8 page-fade">
    <div class="flex justify-between items-center bg-white dark:bg-zinc-900 p-6 border border-slate-200 dark:border-zinc-800 rounded-xl shadow-sm">
        <div class="flex space-x-4">
            <a href="{{ route('journal.create') }}" class="bg-orange-600 px-6 py-2 text-[10px] font-black uppercase tracking-widest text-white hover:bg-orange-700 transition-all rounded-lg">
                Новая запись
            </a>
        </div>
        <div class="text-[10px] font-black uppercase text-slate-400 dark:text-zinc-500 tracking-widest">
            История за все время
        </div>
    </div>

    @forelse($workouts as $workout)
    <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shadow-sm rounded-2xl overflow-hidden mb-8">
        <!-- Шапка тренировки -->
        <div class="p-8 border-b border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-800/30 flex justify-between items-center">
            <div class="flex items-center space-x-8">
                <div class="flex flex-col">
                    <span class="text-4xl font-black italic text-slate-900 dark:text-white leading-none tracking-tighter">
                        {{ $workout->date->format('d.m') }}
                    </span>
                    <span class="text-[10px] font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mt-1">
                        {{ $workout->date->format('Y') }}
                    </span>
                </div>
                <div class="h-12 w-px bg-slate-200 dark:bg-zinc-800"></div>
                <div class="flex items-center space-x-2 text-orange-500 font-black italic text-xs">
                    @for($i=1; $i<=5; $i++)
                        <span class="{{ $i <= $workout->feeling ? 'opacity-100' : 'opacity-20 text-slate-300 dark:text-zinc-700' }}">★</span>
                    @endfor
                </div>
            </div>
            <div class="text-right">
                <p class="text-[9px] font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest">Общий объем</p>
                <p class="text-lg font-black text-slate-900 dark:text-white italic">{{ $workout->sets->sum(fn($s) => $s->weight * $s->reps) }} кг</p>
            </div>
        </div>
        
        <!-- Таблица упражнений -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black uppercase text-slate-400 dark:text-zinc-500 border-b border-slate-100 dark:border-zinc-800 bg-white dark:bg-zinc-900">
                        <th class="p-6">Упражнение</th>
                        <th class="p-6 text-center">Вес</th>
                        <th class="p-6 text-center">Повторы</th>
                        <th class="p-6 text-center text-orange-600 italic">1RM CALC</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-zinc-800/50">
                    @foreach($workout->sets as $set)
                    <tr class="hover:bg-slate-50 dark:hover:bg-orange-600/5 transition-all">
                        <td class="p-6">
                            <span class="text-sm font-black text-slate-900 dark:text-zinc-100 uppercase italic tracking-tighter">
                                {{ $set->exercise->name }}
                            </span>
                        </td>
                        <td class="p-6 text-center font-black text-slate-900 dark:text-white text-xl italic">{{ $set->weight }} кг</td>
                        <td class="p-6 text-center font-black text-slate-400 dark:text-zinc-500">{{ $set->reps }}</td>
                        <td class="p-6 text-center font-black text-orange-600 italic">{{ number_format($set->one_rm, 1) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @empty
    <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 p-20 text-center rounded-2xl">
        <p class="text-slate-400 dark:text-zinc-600 font-black uppercase tracking-widest italic">Журнал пуст. Время первой тренировки!</p>
    </div>
    @endforelse
</div>
@endsection
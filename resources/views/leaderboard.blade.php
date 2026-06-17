@extends('layouts.arm-stage')
@section('title', 'Глобальный Рейтинг')
@laravelPWA
@section('content')
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#1f2a38">
<div class="space-y-12 animate-in fade-in duration-700">
    <div class="flex items-center space-x-4 mb-8">
        <div class="bg-orange-600 p-3 rotate-45">
            <svg class="w-6 h-6 text-white -rotate-45" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
            </svg>
        </div>
        <div>
            <h2 class="text-2xl font-black uppercase italic dark:text-white text-slate-900">Зал Атлетов</h2>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Топ-показатели всех участников системы</p>
        </div>
    </div>

    @if($rankings->isEmpty())
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 p-20 text-center">
            <p class="text-zinc-500 font-black uppercase tracking-widest italic">Данных для рейтинга пока недостаточно</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            @foreach($rankings as $exName => $players)
            <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-800/30 flex justify-between items-center">
                    <h3 class="text-sm font-black uppercase italic text-slate-900 dark:text-white">{{ $exName }}</h3>
                    <span class="text-[9px] font-black px-2 py-0.5 bg-orange-600 text-white uppercase">{{ $players->first()->technique }}</span>
                </div>
                
                <div class="divide-y divide-slate-100 dark:divide-zinc-800">
                    @foreach($players->take(5) as $index => $player)
                    <div class="p-5 flex items-center justify-between group hover:bg-orange-600/5 transition-all">
                        <div class="flex items-center space-x-4">
                            <span class="text-2xl font-black italic {{ $index == 0 ? 'text-orange-600' : 'text-slate-200 dark:text-zinc-800' }}">
                                0{{ $index + 1 }}
                            </span>
                            <div class="flex flex-col">
                                <span class="text-sm font-black uppercase text-slate-900 dark:text-zinc-100 tracking-tight">
                                    {{ $player->user_name }}
                                </span>
                                <span class="text-[9px] font-bold text-slate-400 uppercase">Атлет системы</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-black text-slate-900 dark:text-white italic tabular-nums leading-none">
                                {{ $player->max_weight }} <span class="text-[10px] text-orange-600 not-italic uppercase ml-1">кг</span>
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection 
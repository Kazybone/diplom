@extends('layouts.arm-stage')
@section('title', 'История побед')
@laravelPWA
@section('content')
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#1f2a38">
<div class="space-y-10 animate-in fade-in duration-700">
    <div class="flex justify-end">
        <a href="{{ route('competitions.create') }}" class="bg-orange-600 p-2 text-white">
    + Добавить турнир
</a>
    </div>

    @if($comps->isEmpty())
        <!-- Состояние, когда турниров еще нет -->
        <div class="border-4 border-dashed border-zinc-900 p-20 flex flex-col items-center justify-center text-center">
            <svg class="w-16 h-16 text-zinc-800 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
            </svg>
            <p class="text-zinc-600 font-black uppercase tracking-widest italic">Список турниров пуст. Время побеждать!</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($comps as $comp)
            <div class="bg-zinc-900 border border-zinc-800 p-10 relative overflow-hidden group hover:border-orange-600 transition-all shadow-2xl">
                
                <div class="flex justify-between items-start mb-10 relative z-10">
                    <div class="flex flex-col">
                        <h3 class="text-3xl font-black text-white uppercase italic leading-none tracking-tighter mb-2 group-hover:text-orange-500 transition-colors">
                            {{ $comp->name }}
                        </h3>
                        <div class="flex items-center space-x-2 text-[10px] font-black uppercase text-zinc-500 tracking-widest">
                            <svg class="w-3 h-3 text-orange-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            <span>{{ $comp->date->format('F, Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-6 border-t border-zinc-800 pt-8 relative z-10">
                    <div class="flex flex-col">
                        <span class="text-[9px] font-black text-zinc-600 uppercase tracking-widest mb-1">Результат</span>
                        <span class="text-xl font-black text-orange-500 italic leading-none">{{ $comp->place }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[9px] font-black text-zinc-600 uppercase tracking-widest mb-1">Рука</span>
                        <span class="text-xl font-black text-white italic leading-none">{{ $comp->arm }}</span>
                    </div>
                    <div class="flex flex-col text-right">
                        <span class="text-[9px] font-black text-zinc-600 uppercase tracking-widest mb-1">Категория</span>
                        <span class="text-xl font-black text-white italic leading-none">{{ $comp->category }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
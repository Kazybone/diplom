@extends('layouts.arm-stage')
@section('title', 'Регистрация турнира')
@laravelPWA
@section('content')
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#1f2a38">
<div class="max-w-2xl mx-auto">
    <form action="{{ route('competitions.store') }}" method="POST" class="space-y-8 animate-in fade-in duration-500">
        @csrf
        
        <div class="bg-zinc-900 border border-zinc-800 p-10 shadow-2xl relative overflow-hidden">

            <div class="space-y-6 relative z-10">
                <!-- Название -->
                <div>
                    <label class="text-[10px] font-black uppercase text-zinc-500 block mb-2 tracking-widest">Название турнира</label>
                    <input type="text" name="name" required placeholder="Напр: Чемпионат мира 2024" 
                        class="w-full bg-zinc-950 border-zinc-800 text-white font-bold p-4 focus:border-orange-600 outline-none transition-all uppercase text-sm">
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Дата -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-zinc-500 block mb-2 tracking-widest">Дата проведения</label>
                        <input type="date" name="date" required value="{{ date('Y-m-d') }}"
                            class="w-full bg-zinc-950 border-zinc-800 text-white font-bold p-4 focus:border-orange-600 outline-none transition-all">
                    </div>
                    <!-- Категория -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-zinc-500 block mb-2 tracking-widest">Весовая категория</label>
                        <input type="text" name="category" required placeholder="Напр: 95 КГ" 
                            class="w-full bg-zinc-950 border-zinc-800 text-white font-bold p-4 focus:border-orange-600 outline-none transition-all uppercase text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Рука -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-zinc-500 block mb-2 tracking-widest">Боевая рука</label>
                        <select name="arm" class="w-full bg-zinc-950 border-zinc-800 text-white font-bold p-4 focus:border-orange-600 outline-none transition-all uppercase text-sm">
                            <option value="ПРАВАЯ">ПРАВАЯ</option>
                            <option value="ЛЕВАЯ">ЛЕВАЯ</option>
                            <option value="ДВОЕБОРЬЕ">ДВОЕБОРЬЕ</option>
                        </select>
                    </div>
                    <!-- Место -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-zinc-500 block mb-2 tracking-widest">Занятое место</label>
                        <input type="text" name="place" required placeholder="Напр: 1 МЕСТО" 
                            class="w-full bg-zinc-950 border-zinc-800 text-orange-600 font-black p-4 focus:border-orange-600 outline-none transition-all uppercase text-sm italic">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-4">
            <a href="{{ route('competitions') }}" class="flex-1 bg-zinc-900 text-zinc-500 text-center py-5 font-black uppercase italic tracking-widest hover:text-white transition-all border border-zinc-800">
                Отмена
            </a>
            <button type="submit" class="flex-[2] bg-orange-600 hover:bg-orange-700 text-white font-black py-5 uppercase italic tracking-widest shadow-2xl shadow-orange-900/40 transition-all active:scale-95">
                СОХРАНИТЬ РЕЗУЛЬТАТ
            </button>
        </div>
    </form>
</div>
@endsection
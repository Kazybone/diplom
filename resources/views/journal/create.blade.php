<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@extends('layouts.arm-stage')
@section('title', 'Новая тренировка')

@section('content')
<div class="max-w-4xl mx-auto" x-data="{ sets: [{ exercise_id: '', weight: '', reps: '' }] }">
    <form action="{{ route('journal.store') }}" method="POST" class="space-y-8 animate-in fade-in duration-500">
        @csrf
        
        <!-- Заголовок тренировки -->
        <div class="bg-zinc-900 border border-zinc-800 p-8 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-orange-600/5 rotate-45 translate-x-16 -translate-y-16"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                <div>
                    <label class="text-[10px] font-black uppercase text-zinc-500 block mb-2 tracking-widest">Дата тренировки</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}" 
                        class="w-full bg-zinc-950 border-zinc-800 text-white font-bold p-4 focus:border-orange-600 outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-zinc-500 block mb-2 tracking-widest">Самочувствие (1-5)</label>
                    <div class="flex items-center space-x-4 bg-zinc-950 p-3 border border-zinc-800">
                        <input type="range" name="feeling" min="1" max="5" value="5" class="flex-1 accent-orange-600">
                        <span class="text-orange-600 font-black italic">MAX</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Список упражнений -->
        <div class="space-y-4">
            <h3 class="text-xl font-black uppercase italic text-white tracking-tighter flex items-center">
                <span class="bg-orange-600 w-2 h-8 mr-3"></span> Упражнения в логе
            </h3>
            
            <template x-for="(set, index) in sets" :key="index">
                <div class="bg-zinc-900 border border-zinc-800 p-6 flex flex-wrap md:flex-nowrap items-end gap-6 group hover:border-zinc-700 transition-all">
                    <!-- Выбор упражнения -->
                    <div class="flex-1 min-w-[250px]">
                        <label class="text-[9px] font-black text-zinc-600 uppercase mb-1 block tracking-widest">Упражнение</label>
                        <select :name="`sets[${index}][exercise_id]`" required 
                            class="w-full bg-zinc-950 border-zinc-800 text-white text-xs font-bold p-4 focus:border-orange-600 outline-none uppercase tracking-tighter">
                            <option value="">Выберите движение...</option>
                            @foreach($exercises as $ex)
                                <option value="{{ $ex->id }}">{{ $ex->name }} [{{ $ex->technique }}]</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Вес -->
                    <div class="w-full md:w-32">
                        <label class="text-[9px] font-black text-zinc-600 uppercase mb-1 block tracking-widest">Вес (кг)</label>
                        <input type="number" step="0.5" :name="`sets[${index}][weight]`" required placeholder="0"
                            class="w-full bg-zinc-950 border-zinc-800 text-white font-black p-4 focus:border-orange-600 outline-none text-xl italic tabular-nums">
                    </div>

                    <!-- Повторы -->
                    <div class="w-full md:w-32">
                        <label class="text-[9px] font-black text-zinc-600 uppercase mb-1 block tracking-widest">Повторы</label>
                        <input type="number" :name="`sets[${index}][reps]`" required placeholder="0"
                            class="w-full bg-zinc-950 border-zinc-800 text-white font-black p-4 focus:border-orange-600 outline-none text-xl tabular-nums">
                    </div>

                    <!-- Удалить -->
                    <button type="button" @click="sets.splice(index, 1)" class="p-4 text-zinc-800 hover:text-red-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            </template>

            <!-- Кнопка добавить поле -->
            <button type="button" @click="sets.push({ exercise_id: '', weight: '', reps: '' })" 
                class="w-full py-6 border-2 border-dashed border-zinc-800 text-[11px] font-black uppercase tracking-[0.3em] text-zinc-600 hover:border-orange-600 hover:text-orange-600 hover:bg-orange-600/5 transition-all group">
                <span class="group-hover:scale-110 transition-transform inline-block">+ Добавить упражнение в список</span>
            </button>
        </div>

        <!-- Кнопка сохранения -->
        <div class="pt-10">
            <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-black py-6 uppercase italic tracking-[0.2em] shadow-2xl shadow-orange-900/40 transition-all active:scale-[0.98]">
                ФИНАЛИЗИРОВАТЬ ТРЕНИРОВКУ
            </button>
        </div>
    </form>
</div>
@endsection
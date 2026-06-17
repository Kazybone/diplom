@extends('layouts.arm-stage')
@section('title', 'Лаборатория Силы')
@laravelPWA
@section('content')
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#1f2a38">
<div class="max-w-4xl mx-auto space-y-10 page-fade" x-data="{ 
    weight: 50, 
    reps: 1, 
    bodyWeight: 80,
    get oneRM() { return Math.round(this.weight * (1 + this.reps / 30)) },
    get ratio() { return (this.oneRM / this.bodyWeight).toFixed(2) }
}">
    
    <!-- Главная панель калькулятора -->
    <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 p-10 rounded-2xl shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-orange-600/5 rotate-45 translate-x-32 -translate-y-32"></div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 relative z-10">
            <!-- Ввод данных -->
            <div class="md:col-span-2 space-y-6 border-r border-slate-100 dark:border-zinc-800 pr-0 md:pr-10">
                <h3 class="text-xl font-black uppercase italic text-slate-900 dark:text-white tracking-tighter flex items-center">
                    <span class="w-2 h-6 bg-orange-600 mr-3"></span> Параметры подхода
                </h3>
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 mb-2 block">Рабочий вес (кг)</label>
                        <input type="number" x-model="weight" class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-2xl font-black italic text-orange-600 outline-none focus:border-orange-600 transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 mb-2 block">Повторения</label>
                        <input type="number" x-model="reps" class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-2xl font-black italic text-slate-900 dark:text-white outline-none focus:border-orange-600 transition-all">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 mb-2 block">Ваш собственный вес (кг)</label>
                    <input type="number" x-model="bodyWeight" class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-lg font-black text-slate-500 outline-none focus:border-orange-600 transition-all">
                </div>
            </div>

            <!-- Результат 1ПМ -->
            <div class="flex flex-col justify-center items-center text-center">
                <p class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] mb-2">Прогноз 1ПМ</p>
                <p class="text-7xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none" x-text="oneRM"></p>
                <p class="text-orange-600 font-black text-xs mt-2 uppercase italic tracking-widest">Максимальная сила</p>
                
                <div class="mt-8 pt-6 border-t border-slate-100 dark:border-zinc-800 w-full">
                    <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Относительная сила</p>
                    <p class="text-2xl font-black text-slate-900 dark:text-white italic" x-text="ratio + 'x'"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Таблица процентов -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 p-8 rounded-2xl">
            <h4 class="text-sm font-black uppercase italic text-slate-400 mb-6 tracking-widest">Процентная сетка нагрузки</h4>
            <div class="space-y-4">
                <template x-for="pct in [95, 90, 85, 80, 75, 70, 60, 50]">
                    <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-zinc-950 border border-slate-100 dark:border-zinc-800 rounded-lg">
                        <span class="text-[10px] font-black text-slate-400 uppercase" x-text="pct + '%'"></span>
                        <div class="h-px flex-1 border-b border-dashed border-slate-200 dark:border-zinc-800 mx-4"></div>
                        <span class="text-lg font-black text-slate-900 dark:text-white italic tabular-nums" x-text="Math.round(oneRM * (pct/100)) + ' кг'"></span>
                    </div>
                </template>
            </div>
        </div>

        <!-- Инфо-блок -->
        <div class="bg-orange-600 p-10 rounded-2xl text-white shadow-xl shadow-orange-600/20 flex flex-col justify-between">
            <div>
                <svg class="w-12 h-12 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-3xl font-black uppercase italic tracking-tighter mb-4 leading-none">Методика расчета</h3>
                <p class="text-sm font-medium leading-relaxed opacity-90 uppercase tracking-tight">
                    Калькулятор использует формулу Эпли для прогнозирования максимального веса на одно повторение. 
                    <br><br>
                    Коэффициент атлетизма (<span x-text="ratio"></span>) показывает, во сколько раз вы сильнее собственного веса. Для элитных рукоборцев в пронации этот показатель часто превышает 0.8-1.0.
                </p>
            </div>
            
        </div>
    </div>
</div>
@endsection
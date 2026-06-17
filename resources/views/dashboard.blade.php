@extends('layouts.arm-stage')
@section('title', 'Зал Славы')
@laravelPWA
@section('content')
<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#1f2a38">
<div class="space-y-10 page-fade">
    
    <!-- Сетка рекордов -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($prs as $pr)
        <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 p-6 shadow-sm rounded-xl transition-all">
            <span class="text-[9px] font-black uppercase px-2 py-0.5 bg-orange-600 text-white tracking-widest">{{ $pr->technique }}</span>
            <h4 class="text-xs font-black text-slate-400 dark:text-zinc-500 uppercase mt-4 tracking-widest">{{ $pr->name }}</h4>
            <p class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter">{{ $pr->max_weight }} KG</p>
            <p class="text-[9px] font-bold text-slate-400 uppercase mt-4 italic border-t border-slate-50 dark:border-zinc-800 pt-2 text-right">
                1RM: {{ number_format($pr->max_one_rm, 1) }}
            </p>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 p-12 text-center rounded-xl">
            <p class="text-slate-400 uppercase font-black italic tracking-widest">Данные для рекордов отсутствуют</p>
        </div>
        @endforelse
</div>

<!-- Подключаем ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    // Функция для получения текущей темы
    const getChartTheme = () => localStorage.getItem('theme') === 'dark' ? 'dark' : 'light';

    // 1. Настройка графика объема
    const volumeOptions = {
        series: [{
            name: 'Объем (кг)',
            data: @json($volumeData->pluck('total_volume') ?? [])
        }],
        chart: {
            type: 'area',
            height: 300,
            toolbar: { show: false },
            background: 'transparent', // Делаем фон прозрачным, чтобы не было черных квадратов
            fontFamily: 'Inter, sans-serif'
        },
        colors: ['#ea580c'],
        stroke: { curve: 'smooth', width: 3 },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.45,
                opacityTo: 0.05
            }
        },
        xaxis: {
            categories: @json($volumeData->pluck('date') ?? []),
            labels: { style: { colors: '#94a3b8', fontSize: '10px' } }
        },
        yaxis: {
            labels: { style: { colors: '#94a3b8', fontSize: '10px' } }
        },
        grid: { borderColor: '#94a3b8', strokeDashArray: 4, opacity: 0.1 },
        theme: { mode: getChartTheme() },
        dataLabels: { enabled: false }
    };

    // 2. Настройка кругового графика
    const techOptions = {
        series: [45, 30, 25], // Здесь можно подставить реальные проценты
        chart: { 
            type: 'donut', 
            height: 300,
            background: 'transparent'
        },
        labels: ['ВЕРХ', 'КРЮК', 'БОК'],
        colors: ['#3b82f6', '#ef4444', '#10b981'],
        stroke: { show: false },
        legend: {
            position: 'bottom',
            labels: { colors: '#94a3b8' }
        },
        theme: { mode: getChartTheme() },
        plotOptions: {
            pie: {
                donut: {
                    size: '75%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'СТИЛЬ',
                            color: '#94a3b8',
                            formatter: () => 'TOP'
                        }
                    }
                }
            }
        }
    };

    // Инициализация
    const vChart = new ApexCharts(document.querySelector("#volumeChart"), volumeOptions);
    const tChart = new ApexCharts(document.querySelector("#techChart"), techOptions);
    
    vChart.render();
    tChart.render();

    // Следим за переключением темы, чтобы графики мгновенно перекрашивались
    window.addEventListener('click', () => {
        setTimeout(() => {
            const newTheme = getChartTheme();
            vChart.updateOptions({ theme: { mode: newTheme } });
            tChart.updateOptions({ theme: { mode: newTheme } });
        }, 50);
    });
</script>
@endsection
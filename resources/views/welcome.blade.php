<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#1f2a38">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arm-Stage // Performance Tracker</title>
    
    <!-- Прямое подключение Tailwind через CDN (не требует сборки) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;900&display=swap" rel="stylesheet">
    
    <script>
        // Настраиваем кастомные цвета прямо здесь
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'zinc-950': '#09090b',
                        'zinc-900': '#18181b',
                        'orange-600': '#ea580c',
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Дополнительная страховка: жестко ограничиваем размеры всех иконок */
        svg {
            width: 24px;
            height: 24px;
        }
        /* Но для логотипа в сайдбаре сделаем исключение, если нужно */
        .w-12 svg {
            width: 24px;
            height: 24px;
        }
    </style>
</head>
<body class="bg-zinc-950 text-white font-sans antialiased overflow-hidden">
    <!-- Фоновый градиент -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-orange-600/10 via-transparent to-transparent"></div>

    <div class="relative min-h-screen flex flex-col items-center justify-center p-6">
        <!-- Логотип -->
        <div class="w-20 h-20 bg-orange-600 flex items-center justify-center rotate-45 mb-12 shadow-2xl shadow-orange-600/20">
            <svg class="w-10 h-10 -rotate-45 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        </div>

        <h1 class="text-7xl md:text-9xl font-black italic tracking-tighter uppercase mb-4 text-center">
            Arm <span class="text-orange-600">Stage</span>
        </h1>
        <p class="text-zinc-500 font-bold uppercase tracking-[0.5em] mb-12 text-center text-xs md:text-sm">
            Профессиональный дневник армрестлера
        </p>

        <div class="flex flex-col md:flex-row gap-6 w-full max-w-md">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="flex-1 bg-white text-black text-center py-5 font-black uppercase italic tracking-widest hover:bg-orange-600 hover:text-white transition-all">В ЛИЧНЫЙ КАБИНЕТ</a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 bg-white text-black text-center py-5 font-black uppercase italic tracking-widest hover:bg-orange-600 hover:text-white transition-all">ВОЙТИ</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="flex-1 border-2 border-white/20 text-white text-center py-5 font-black uppercase italic tracking-widest hover:border-orange-600 transition-all">РЕГИСТРАЦИЯ</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</body>
</html>
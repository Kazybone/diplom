<!DOCTYPE html>
<html lang="ru" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arm-Stage // Performance Tracker</title>
    
        <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class', 
            theme: {
                extend: {
                    colors: {
                        'zinc-950': '#09090b',
                        'orange-600': '#ea580c',
                    }
                }
            }
        }
    </script>

    <style>
        * {
            transition: background-color 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                        border-color 0.4s ease, 
                        color 0.4s ease;
        }
        body { font-family: 'Inter', sans-serif; }
        svg { width: 24px; height: 24px; }
        
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-marquee {
        display: flex;
        width: max-content;
        animation: marquee 20s linear infinite;
    }
    .animate-marquee:hover {
        animation-play-state: paused;
    }

    </style>
</head>
<body class="bg-slate-50 dark:bg-zinc-950 text-slate-900 dark:text-zinc-300 antialiased">

    <aside class="fixed left-0 top-0 h-full w-20 bg-white dark:bg-zinc-900 border-r border-slate-200 dark:border-zinc-800 flex flex-col items-center py-8 z-50">
        <div class="w-12 h-12 bg-orange-600 flex items-center justify-center mb-10 rotate-45 shadow-lg shadow-orange-600/20">
            <svg class="w-6 h-6 -rotate-45 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
        </div>
       <nav class="flex flex-col space-y-8">
    <!-- Дашборд -->
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-orange-600' : 'text-slate-400 dark:text-zinc-600' }} hover:text-orange-600 transition-colors">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
    </a>

    <!-- Журнал -->
    <a href="{{ route('journal') }}" class="{{ request()->routeIs('journal*') ? 'text-orange-600' : 'text-slate-400 dark:text-zinc-600' }} hover:text-orange-600 transition-colors">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
    </a>

    <!-- Рейтинг -->
    <a href="{{ route('leaderboard') }}" class="{{ request()->routeIs('leaderboard') ? 'text-orange-600' : 'text-slate-400 dark:text-zinc-600' }} hover:text-orange-600 transition-colors">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
    </a>

    <!-- Соревнования -->
    <a href="{{ route('competitions') }}" class="{{ request()->routeIs('competitions*') ? 'text-orange-600' : 'text-slate-400 dark:text-zinc-600' }} hover:text-orange-600 transition-colors">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
    </a>

    <!-- Калькулятор -->
    <a href="{{ route('calculator') }}" class="{{ request()->routeIs('calculator') ? 'text-orange-600' : 'text-slate-400 dark:text-zinc-600' }} hover:text-orange-600 transition-colors">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
    </a>
</nav>
    </aside>

    <main class="pl-20 min-h-screen">
        <header class="h-32 bg-white dark:bg-zinc-900 border-b border-slate-200 dark:border-zinc-800 flex items-center px-10 justify-between sticky top-0 z-40">
            <div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white uppercase italic tracking-tighter">@yield('title')</h1>
                <p class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-[0.3em]">Arm-Stage // Performance</p>
            </div>
            
            <div class="flex items-center space-x-8">
                <button 
                    @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')"
                    class="relative w-14 h-8 flex items-center bg-slate-200 dark:bg-zinc-800 rounded-full p-1 transition-colors duration-300"
                >
                    <div 
                        class="bg-white dark:bg-orange-600 w-6 h-6 rounded-full shadow-md transform transition-transform duration-300 flex items-center justify-center"
                        :class="darkMode ? 'translate-x-6' : 'translate-x-0'"
                    >
                        <template x-if="!darkMode">
                            <svg class="w-3 h-3 text-orange-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </template>
                        <template x-if="darkMode">
                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        </template>
                    </div>
                </button>

                <div class="flex items-center space-x-4 border-l border-slate-200 dark:border-zinc-800 pl-8 font-black uppercase text-[10px]">
                    <span class="text-slate-500">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-slate-400 hover:text-red-500 transition-colors">Выход</button>
                    </form>
                </div>
            </div>
        </header>

        <div class="p-10 max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    <footer class="fixed bottom-0 left-0 w-full h-10 bg-slate-900 dark:bg-orange-600 flex items-center justify-between px-10 z-[100]">
        <div class="flex items-center justify-center">
            
            
        </div>
    </footer>
</body>
</html>
<!DOCTYPE html>
<html lang="ru" x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Arm-Stage // Авторизация</title>

        <!-- Подключаем Tailwind и Alpine.js -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <script>
            tailwind.config = {
                darkMode: 'class',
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
            /* Swift-переход */
            * {
                transition: background-color 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                            border-color 0.4s ease, 
                            color 0.4s ease;
            }
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="font-sans text-slate-900 dark:text-zinc-300 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50 dark:bg-zinc-950 relative overflow-hidden">
            
            <!-- Декоративный фон (меняется в зависимости от темы) -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-orange-600/10 dark:from-orange-600/5 via-transparent to-transparent"></div>

            <!-- Переключатель темы (Swift Toggle) -->
            <div class="absolute top-10 right-10 z-50">
                <button 
                    @click="darkMode = !darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')"
                    class="w-14 h-8 flex items-center bg-slate-200 dark:bg-zinc-800 rounded-full p-1 transition-all duration-300"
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
            </div>

            <div class="z-10">
                <a href="/" class="flex flex-col items-center mb-8 group">
                    <div class="w-16 h-16 bg-orange-600 flex items-center justify-center rotate-45 shadow-lg shadow-orange-600/20 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 -rotate-45 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <span class="text-3xl font-black italic uppercase tracking-tighter text-slate-900 dark:text-white">Arm <span class="text-orange-600">Stage</span></span>
                </a>
            </div>

            <!-- Карточка формы (Адаптивные цвета) -->
            <div class="w-full sm:max-w-md mt-6 px-10 py-10 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shadow-2xl z-10 relative">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
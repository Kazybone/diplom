<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Arm-Stage</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;900&display=swap" rel="stylesheet">
</head>
<body class="bg-zinc-950 text-zinc-300 font-sans antialiased">
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-full w-20 bg-zinc-900 border-r border-zinc-800 flex flex-col items-center py-8 z-50">
        <div class="w-12 h-12 bg-orange-600 flex items-center justify-center mb-10 rotate-45 shadow-lg shadow-orange-900/20">
            <svg class="w-6 h-6 -rotate-45 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        </div>
        <nav class="flex flex-col space-y-8">
            <a href="/dashboard" class="text-zinc-600 hover:text-orange-500 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg></a>
            <a href="/journal" class="text-zinc-600 hover:text-orange-500 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg></a>
            <a href="/competitions" class="text-zinc-600 hover:text-orange-500 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg></a>
        </nav>
    </aside>

    <main class="pl-20">
        <!-- Header -->
        <header class="h-32 bg-zinc-900 border-b border-zinc-800 flex items-center px-10 justify-between relative overflow-hidden">
            <div class="relative z-10">
                <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter">@yield('title')</h1>
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-[0.3em]">Arm-Stage // Performance Tracker</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-[10px] font-black uppercase text-zinc-500 hover:text-white transition-colors">Выйти</button></form>
        </header>

        <div class="p-10 max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    
</body>
</html>
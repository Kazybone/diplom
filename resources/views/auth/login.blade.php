<!--resources/views/auth/login.blade.php-->
<x-guest-layout>
    <h2 class="text-xl font-black uppercase italic text-white mb-6 text-center tracking-widest">Вход в систему</h2>
@laravelPWA
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <label class="block text-[10px] font-black uppercase text-zinc-500 mb-2">Email</label>
            <input type="email" name="email" ... 
            class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-xs font-bold uppercase text-slate-900 dark:text-white focus:border-orange-600 outline-none transition-all" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-[10px]" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-[10px]" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <label class="block text-[10px] font-black uppercase text-zinc-500 mb-2">Пароль</label>
            <input type="password" name="password" ... 
            class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-xs font-bold uppercase text-slate-900 dark:text-white focus:border-orange-600 outline-none transition-all" />
        </div>

        <div class="flex items-center justify-between mt-8">
            <label class="inline-flex items-center">
                <input type="checkbox" name="remember" class="bg-zinc-950 border-zinc-800 text-orange-600">
                <span class="ms-2 text-[10px] font-black uppercase text-zinc-500 italic">Запомнить меня</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-[10px] font-black uppercase text-zinc-600 hover:text-orange-600">Забыли пароль?</a>
            @endif
        </div>

        <button type="submit" class="w-full mt-8 bg-orange-600 hover:bg-orange-700 text-white font-black py-4 uppercase italic tracking-widest transition-all shadow-lg shadow-orange-900/20">
            Войти в зал
        </button>

        <div class="mt-6 text-center">
            <a href="{{ route('register') }}" class="text-[10px] font-black text-zinc-500 hover:text-white uppercase tracking-widest">Нет аккаунта? Регистрация</a>
        </div>
    </form>
</x-guest-layout>
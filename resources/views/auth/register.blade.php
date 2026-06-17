<!--resources/views/auth/register.blade.php-->
<x-guest-layout>
    <h2 class="text-xl font-black uppercase italic text-white mb-6 text-center tracking-widest">Создать аккаунт</h2>
@laravelPWA
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <label class="block text-[10px] font-black uppercase text-zinc-500 mb-2">Имя атлета</label>
           
            <input type="name" name="name" ... 
            class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-xs font-bold uppercase text-slate-900 dark:text-white focus:border-orange-600 outline-none transition-all" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-[10px]" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <label class="block text-[10px] font-black uppercase text-zinc-500 mb-2">Email</label>
            <input type="email" name="email" ... 
            class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-xs font-bold uppercase text-slate-900 dark:text-white focus:border-orange-600 outline-none transition-all" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-[10px]" />            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-[10px]" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label class="block text-[10px] font-black uppercase text-zinc-500 mb-2">Пароль</label>
           <input type="password" name="password" required ... 
            class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-xs font-bold uppercase text-slate-900 dark:text-white focus:border-orange-600 outline-none transition-all" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-[10px]" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-[10px]" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label class="block text-[10px] font-black uppercase text-zinc-500 mb-2">Повторите пароль</label>
            <input type="password" name="password_confirmation" required ... 
            class="w-full bg-slate-50 dark:bg-zinc-950 border border-slate-200 dark:border-zinc-800 p-4 text-xs font-bold uppercase text-slate-900 dark:text-white focus:border-orange-600 outline-none transition-all" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-[10px]" />

        <button type="submit" class="w-full mt-8 bg-orange-600 hover:bg-orange-700 text-white font-black py-4 uppercase italic tracking-widest transition-all shadow-lg shadow-orange-900/20">
            Зарегистрироваться
        </button>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-[10px] font-black text-zinc-500 hover:text-white uppercase tracking-widest">Уже есть аккаунт? Войти</a>
        </div>
    </form>
</x-guest-layout>
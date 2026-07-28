<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6">
    <!-- Header Text -->
    <div class="text-center space-y-1">
        <h2 class="font-outfit font-black text-2xl text-slate-900 dark:text-white">Selamat Datang</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">Silakan masuk ke akun E-Library Anda untuk melanjutkan membaca.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-center text-sm font-semibold text-emerald-500" :status="session('status')" />

    <form wire:submit="login" class="space-y-4">
        <!-- Email Address -->
        <div class="space-y-1">
            <label for="email" class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-450">Alamat Email</label>
            <div class="relative flex items-center">
                <span class="absolute left-4 text-slate-400 dark:text-slate-500">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/>
                    </svg>
                </span>
                <input wire:model="form.email" id="email" 
                       type="email" name="email" required autofocus autocomplete="username"
                       placeholder="nama@sekolah.sch.id"
                       class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 text-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all dark:text-white" />
            </div>
            <x-input-error :messages="$errors->get('form.email')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <!-- Password -->
        <div class="space-y-1">
            <div class="flex justify-between items-center">
                <label for="password" class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-455">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors" href="{{ route('password.request') }}" wire:navigate>
                        Lupa Sandi?
                    </a>
                @endif
            </div>
            <div class="relative flex items-center">
                <span class="absolute left-4 text-slate-400 dark:text-slate-500">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                <input wire:model="form.password" id="password" 
                       type="password" name="password" required autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 text-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all dark:text-white" />
            </div>
            <x-input-error :messages="$errors->get('form.password')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember" class="inline-flex items-center cursor-pointer select-none">
                <input wire:model="form.remember" id="remember" type="checkbox" 
                       class="rounded border-slate-300 dark:border-slate-700 dark:bg-slate-900 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-slate-900" name="remember">
                <span class="ms-2 text-xs font-semibold text-slate-500 dark:text-slate-400">Ingat Saya</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" 
                    class="w-full py-3 px-4 text-sm font-outfit font-black text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 rounded-2xl shadow-xl shadow-indigo-500/20 hover:shadow-indigo-500/35 transition-all duration-350 hover:scale-[1.01] active:scale-[0.99]">
                Masuk ke E-Library
            </button>
        </div>
    </form>

    <!-- Sign Up Link -->
    @if (Route::has('register'))
        <div class="text-center pt-2">
            <p class="text-xs text-slate-400">
                Belum terdaftar? 
                <a href="{{ route('register') }}" wire:navigate class="font-bold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors">
                    Buat Akun Baru
                </a>
            </p>
        </div>
    @endif
</div>

<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6">
    <!-- Header Text -->
    <div class="text-center space-y-1">
        <h2 class="font-outfit font-black text-2xl text-slate-900 dark:text-white">Pendaftaran Anggota</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">Buat akun E-Library Anda untuk mulai menjelajah buku.</p>
    </div>

    <form wire:submit="register" class="space-y-4">
        <!-- Name -->
        <div class="space-y-1">
            <label for="name" class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-450">Nama Lengkap</label>
            <div class="relative flex items-center">
                <span class="absolute left-4 text-slate-400 dark:text-slate-500">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </span>
                <input wire:model="name" id="name" type="text" required autofocus autocomplete="name"
                       placeholder="Contoh: Budi Santoso"
                       class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 text-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all dark:text-white" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <!-- Email Address -->
        <div class="space-y-1">
            <label for="email" class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-455">Alamat Email</label>
            <div class="relative flex items-center">
                <span class="absolute left-4 text-slate-400 dark:text-slate-500">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/>
                    </svg>
                </span>
                <input wire:model="email" id="email" type="email" required autocomplete="username"
                       placeholder="nama@sekolah.sch.id"
                       class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 text-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all dark:text-white" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <!-- Password -->
        <div class="space-y-1">
            <label for="password" class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-455">Kata Sandi</label>
            <div class="relative flex items-center">
                <span class="absolute left-4 text-slate-400 dark:text-slate-500">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                <input wire:model="password" id="password" type="password" required autocomplete="new-password"
                       placeholder="Minimal 8 karakter..."
                       class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 text-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all dark:text-white" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-1">
            <label for="password_confirmation" class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-455">Konfirmasi Kata Sandi</label>
            <div class="relative flex items-center">
                <span class="absolute left-4 text-slate-400 dark:text-slate-500">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </span>
                <input wire:model="password_confirmation" id="password_confirmation" type="password" required autocomplete="new-password"
                       placeholder="Ulangi kata sandi..."
                       class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 text-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all dark:text-white" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-rose-500" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" 
                    class="w-full py-3 px-4 text-sm font-outfit font-black text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 rounded-2xl shadow-xl shadow-indigo-500/20 hover:shadow-indigo-500/35 transition-all duration-350 hover:scale-[1.01] active:scale-[0.99]">
                Daftar Sekarang
            </button>
        </div>
    </form>

    <!-- Sign In Link -->
    <div class="text-center pt-2">
        <p class="text-xs text-slate-400">
            Sudah terdaftar? 
            <a href="{{ route('login') }}" wire:navigate class="font-bold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors">
                Masuk
            </a>
        </p>
    </div>
</div>

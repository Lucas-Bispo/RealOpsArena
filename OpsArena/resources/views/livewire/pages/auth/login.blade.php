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

<div>
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.35em] text-cyan-300">Acesso seguro</p>
        <h1 class="mt-3 text-2xl font-semibold text-slate-100">Entrar na plataforma</h1>
        <p class="mt-2 text-sm text-slate-400">Use seu e-mail e senha para acessar o simulador de operações AWS.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="space-y-5">
        <div>
            <x-input-label for="email" :value="'E-mail'" />
            <x-text-input wire:model="form.email" id="email" class="mt-1 block w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="'Senha'" />
            <x-text-input wire:model="form.password" id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember" class="inline-flex items-center text-sm text-slate-300">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-white/20 bg-white/5 text-cyan-400 shadow-sm focus:ring-cyan-400" name="remember">
                <span class="ms-2">Lembrar-me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-cyan-300 transition hover:text-cyan-200" href="{{ route('password.request') }}" wire:navigate>
                    Esqueceu sua senha?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center">
            Entrar
        </x-primary-button>
    </form>
</div>

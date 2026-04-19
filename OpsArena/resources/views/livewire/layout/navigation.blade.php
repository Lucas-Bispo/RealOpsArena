<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="border-b border-white/10 bg-slate-950/80 backdrop-blur-xl light:border-slate-200 light:bg-white/90">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3">
                    <x-application-logo class="h-9 w-9 fill-current text-cyan-300 light:text-cyan-600" />
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300 light:text-cyan-700">OpsArena</div>
                        <div class="text-xs text-slate-400 light:text-slate-500">Central de chamados AWS</div>
                    </div>
                </a>

                <div class="hidden items-center gap-6 lg:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.*')" wire:navigate>
                        Meus Tickets
                    </x-nav-link>
                    @if (auth()->user()->isAdmin())
                        <x-nav-link :href="route('templates.index')" :active="request()->routeIs('templates.*')" wire:navigate>
                            Templates
                        </x-nav-link>
                    @endif
                    <x-nav-link :href="route('profile')" :active="request()->routeIs('profile')" wire:navigate>
                        Perfil
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <form action="{{ route('tickets.generate') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-full bg-cyan-400 px-4 py-2 text-xs font-semibold uppercase tracking-[0.25em] text-slate-950 transition hover:bg-cyan-300"
                    >
                        Gerar Ticket
                    </button>
                </form>

                <button
                    type="button"
                    onclick="window.opsArenaTheme.toggle()"
                    class="rounded-full border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-slate-200 transition hover:bg-white/10 light:border-slate-200 light:bg-slate-100 light:text-slate-700 light:hover:bg-slate-200"
                >
                    Alternar tema
                </button>

                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/5 px-3 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 light:border-slate-200 light:bg-slate-100 light:text-slate-700 light:hover:bg-slate-200">
                            <div class="flex flex-col text-right">
                                <span class="text-xs uppercase tracking-[0.25em] text-slate-400 light:text-slate-500">{{ auth()->user()->role->value }}</span>
                                <span x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></span>
                            </div>

                            <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            Perfil
                        </x-dropdown-link>

                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link>
                                Sair
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-slate-400 transition hover:bg-white/10 hover:text-slate-200 light:hover:bg-slate-200 light:hover:text-slate-700">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden border-t border-white/10 lg:hidden light:border-slate-200">
        <div class="space-y-2 px-4 py-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                Dashboard
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.*')" wire:navigate>
                Meus Tickets
            </x-responsive-nav-link>
            @if (auth()->user()->isAdmin())
                <x-responsive-nav-link :href="route('templates.index')" :active="request()->routeIs('templates.*')" wire:navigate>
                    Templates
                </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('profile')" wire:navigate>
                Perfil
            </x-responsive-nav-link>
            <form action="{{ route('tickets.generate') }}" method="POST">
                @csrf
                <button class="w-full rounded-lg bg-cyan-400 px-3 py-2 text-left text-sm font-semibold text-slate-950">
                    Gerar Novo Ticket Aleatório
                </button>
            </form>
            <button onclick="window.opsArenaTheme.toggle()" class="w-full rounded-lg border border-white/10 px-3 py-2 text-left text-sm text-slate-300 light:border-slate-200 light:text-slate-700">
                Alternar tema
            </button>
            <button wire:click="logout" class="w-full text-start">
                <x-responsive-nav-link>
                    Sair
                </x-responsive-nav-link>
            </button>
        </div>
    </div>
</nav>

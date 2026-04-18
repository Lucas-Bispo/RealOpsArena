@php
    /** @var array<string, mixed> $dashboardData */
    $stats = $dashboardData['stats'];
    $filters = $dashboardData['filters'];
    $recentTickets = $dashboardData['recent_tickets'];

    $sidebarItems = [
        ['label' => 'Dashboard', 'route' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
        ['label' => 'Meus Tickets', 'route' => route('tickets.index'), 'active' => request()->routeIs('tickets.*')],
        ['label' => 'Gerar Novo Ticket Aleatório', 'route' => '#generate-ticket', 'active' => false],
        ['label' => 'Templates', 'route' => route('templates.index'), 'active' => request()->routeIs('templates.*')],
        ['label' => 'Perfil', 'route' => route('profile'), 'active' => request()->routeIs('profile')],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300 light:text-cyan-700">OpsArena</p>
            <h2 class="mt-2 text-2xl font-semibold text-slate-100 light:text-slate-900">
                Central de chamados
            </h2>
        </div>

        <div class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-4 py-2 text-sm text-emerald-100 light:border-emerald-600/20 light:bg-emerald-100 light:text-emerald-700">
            {{ auth()->user()->name }} online
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-6 xl:grid-cols-[280px,1fr]">
            <aside class="rounded-3xl border border-white/10 bg-slate-950/70 p-5 light:border-slate-200 light:bg-white">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-400 light:text-slate-500">Navegação</p>

                <div class="mt-4 space-y-2">
                    @foreach ($sidebarItems as $item)
                        <a
                            href="{{ $item['route'] }}"
                            @if ($item['route'] !== '#generate-ticket') wire:navigate @endif
                            class="{{ $item['active'] ? 'border-cyan-400/30 bg-cyan-400/12 text-cyan-100 light:bg-cyan-50 light:text-cyan-700' : 'border-transparent bg-white/5 text-slate-300 hover:bg-white/8 light:bg-slate-50 light:text-slate-700 light:hover:bg-slate-100' }} flex rounded-2xl border px-4 py-3 text-sm font-medium transition"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                <form id="generate-ticket" action="{{ route('tickets.generate') }}" method="POST" class="mt-6 space-y-4 rounded-2xl border border-cyan-400/20 bg-cyan-400/10 p-4 light:border-cyan-600/20 light:bg-cyan-50">
                    @csrf
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-cyan-200 light:text-cyan-700">Ação principal</p>
                        <h3 class="mt-2 text-lg font-semibold text-white light:text-slate-900">GERAR NOVO TICKET ALEATÓRIO</h3>
                    </div>

                    <select
                        name="category"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/80 px-4 py-3 text-sm text-slate-100 outline-none light:border-slate-200 light:bg-white light:text-slate-900"
                    >
                        <option value="">Todas as categorias</option>
                        @foreach ($filters['categories'] as $categoryOption)
                            <option value="{{ $categoryOption->value }}">{{ strtoupper($categoryOption->value) }}</option>
                        @endforeach
                    </select>

                    <button class="w-full rounded-full bg-cyan-400 px-4 py-3 text-sm font-semibold uppercase tracking-[0.25em] text-slate-950 transition hover:bg-cyan-300">
                        Gerar agora
                    </button>
                </form>
            </aside>

            <section class="space-y-6">
                @if (session('status'))
                    <div class="rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100 light:border-emerald-600/20 light:bg-emerald-50 light:text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 light:border-slate-200 light:bg-white">
                        <p class="text-sm text-slate-400 light:text-slate-500">Tickets abertos</p>
                        <p class="mt-3 text-3xl font-semibold text-white light:text-slate-900">{{ $stats['open_tickets'] }}</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 light:border-slate-200 light:bg-white">
                        <p class="text-sm text-slate-400 light:text-slate-500">Resolvidos hoje</p>
                        <p class="mt-3 text-3xl font-semibold text-white light:text-slate-900">{{ $stats['resolved_today'] }}</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 light:border-slate-200 light:bg-white">
                        <p class="text-sm text-slate-400 light:text-slate-500">Taxa de acerto</p>
                        <p class="mt-3 text-3xl font-semibold text-white light:text-slate-900">{{ $stats['accuracy_rate'] }}%</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 light:border-slate-200 light:bg-white">
                        <p class="text-sm text-slate-400 light:text-slate-500">Nível atual</p>
                        <p class="mt-3 text-3xl font-semibold text-white light:text-slate-900">{{ $stats['current_level'] }}</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-6 light:border-slate-200 light:bg-white">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.3em] text-slate-400 light:text-slate-500">Filtros rápidos</p>
                            <h3 class="mt-2 text-xl font-semibold text-white light:text-slate-900">Painel operacional do turno</h3>
                        </div>

                        <form method="GET" action="{{ route('dashboard') }}" class="grid gap-3 sm:grid-cols-3">
                            <select
                                name="category"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-100 outline-none light:border-slate-200 light:bg-slate-50 light:text-slate-900"
                            >
                                <option value="">Categoria</option>
                                @foreach ($filters['categories'] as $categoryOption)
                                    <option value="{{ $categoryOption->value }}" @selected($filters['selected_category'] === $categoryOption->value)>
                                        {{ strtoupper($categoryOption->value) }}
                                    </option>
                                @endforeach
                            </select>

                            <select
                                name="difficulty"
                                class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-100 outline-none light:border-slate-200 light:bg-slate-50 light:text-slate-900"
                            >
                                <option value="">Dificuldade</option>
                                @foreach ($filters['difficulties'] as $difficultyOption)
                                    <option value="{{ $difficultyOption->value }}" @selected($filters['selected_difficulty'] === $difficultyOption->value)>
                                        {{ ucfirst($difficultyOption->value) }}
                                    </option>
                                @endforeach
                            </select>

                            <button class="rounded-full border border-white/10 px-4 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10 light:border-slate-200 light:text-slate-700 light:hover:bg-slate-100">
                                Aplicar filtros
                            </button>
                        </form>
                    </div>

                    <div class="mt-6 overflow-hidden rounded-3xl border border-white/10 light:border-slate-200">
                        <div class="grid grid-cols-[1.8fr,0.8fr,0.8fr,0.8fr,0.6fr] gap-4 border-b border-white/10 bg-white/5 px-5 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400 light:border-slate-200 light:bg-slate-50 light:text-slate-500">
                            <div>Ticket</div>
                            <div>Status</div>
                            <div>Dificuldade</div>
                            <div>Categoria</div>
                            <div>Tempo</div>
                        </div>

                        @forelse ($recentTickets as $ticket)
                            <a href="{{ route('tickets.show', $ticket) }}" class="grid grid-cols-[1.8fr,0.8fr,0.8fr,0.8fr,0.6fr] gap-4 border-b border-white/5 px-5 py-4 text-sm text-slate-200 transition hover:bg-white/5 last:border-b-0 light:border-slate-100 light:text-slate-700 light:hover:bg-slate-50">
                                <div>
                                    <div class="font-medium text-white light:text-slate-900">{{ $ticket->title }}</div>
                                    <div class="mt-1 text-xs text-slate-400 light:text-slate-500">{{ $ticket->aws_service }}</div>
                                </div>
                                <div>{{ ucfirst($ticket->status->value) }}</div>
                                <div>{{ ucfirst($ticket->difficulty->value) }}</div>
                                <div>{{ strtoupper($ticket->category->value) }}</div>
                                <div>{{ $ticket->time_spent_seconds }}s</div>
                            </a>
                        @empty
                            <div class="px-5 py-8 text-sm text-slate-400 light:text-slate-500">
                                Nenhum ticket encontrado para os filtros selecionados. Gere um novo ticket para iniciar sua fila de atendimento.
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

@php
    /** @var array<string, mixed> $templateData */
    $stats = $templateData['stats'];
    $filters = $templateData['filters'];
    $templates = $templateData['templates'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300 light:text-cyan-700">OpsArena</p>
            <h2 class="mt-2 text-2xl font-semibold text-slate-100 light:text-slate-900">
                Templates Administrativos
            </h2>
        </div>

        <div class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-4 py-2 text-sm text-cyan-100 light:border-cyan-600/20 light:bg-cyan-100 light:text-cyan-700">
            Área restrita para admin
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="space-y-6">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 light:border-slate-200 light:bg-white">
                    <p class="text-sm text-slate-400 light:text-slate-500">Total de templates</p>
                    <p class="mt-3 text-3xl font-semibold text-white light:text-slate-900">{{ $stats['total_templates'] }}</p>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 light:border-slate-200 light:bg-white">
                    <p class="text-sm text-slate-400 light:text-slate-500">Ativos</p>
                    <p class="mt-3 text-3xl font-semibold text-white light:text-slate-900">{{ $stats['active_templates'] }}</p>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 light:border-slate-200 light:bg-white">
                    <p class="text-sm text-slate-400 light:text-slate-500">Inativos</p>
                    <p class="mt-3 text-3xl font-semibold text-white light:text-slate-900">{{ $stats['inactive_templates'] }}</p>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 light:border-slate-200 light:bg-white">
                    <p class="text-sm text-slate-400 light:text-slate-500">Expert</p>
                    <p class="mt-3 text-3xl font-semibold text-white light:text-slate-900">{{ $stats['expert_templates'] }}</p>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-6 light:border-slate-200 light:bg-white">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-400 light:text-slate-500">Catálogo operacional</p>
                        <h3 class="mt-2 text-xl font-semibold text-white light:text-slate-900">Governança dos incidentes treináveis</h3>
                    </div>

                    <form method="GET" action="{{ route('templates.index') }}" class="grid gap-3 md:grid-cols-4">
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

                        <select
                            name="status"
                            class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-100 outline-none light:border-slate-200 light:bg-slate-50 light:text-slate-900"
                        >
                            <option value="">Status</option>
                            <option value="active" @selected($filters['selected_status'] === 'active')>Ativo</option>
                            <option value="inactive" @selected($filters['selected_status'] === 'inactive')>Inativo</option>
                        </select>

                        <button class="rounded-full border border-white/10 px-4 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10 light:border-slate-200 light:text-slate-700 light:hover:bg-slate-100">
                            Aplicar filtros
                        </button>
                    </form>
                </div>

                <div class="mt-6 overflow-hidden rounded-3xl border border-white/10 light:border-slate-200">
                    <div class="grid grid-cols-[1.5fr,0.8fr,0.8fr,0.8fr,0.9fr] gap-4 border-b border-white/10 bg-white/5 px-5 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400 light:border-slate-200 light:bg-slate-50 light:text-slate-500">
                        <div>Template</div>
                        <div>Categoria</div>
                        <div>Dificuldade</div>
                        <div>Serviço AWS</div>
                        <div>Status</div>
                    </div>

                    @forelse ($templates as $template)
                        <div class="grid grid-cols-[1.5fr,0.8fr,0.8fr,0.8fr,0.9fr] gap-4 border-b border-white/5 px-5 py-4 text-sm text-slate-200 last:border-b-0 light:border-slate-100 light:text-slate-700">
                            <div>
                                <div class="font-medium text-white light:text-slate-900">{{ $template->title }}</div>
                                <div class="mt-1 text-xs text-slate-400 light:text-slate-500">{{ \Illuminate\Support\Str::limit($template->description, 90) }}</div>
                            </div>
                            <div>{{ strtoupper($template->category->value) }}</div>
                            <div>{{ ucfirst($template->difficulty->value) }}</div>
                            <div>{{ $template->aws_service }}</div>
                            <div>
                                <span class="{{ $template->is_active ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200 light:border-emerald-600/20 light:bg-emerald-50 light:text-emerald-700' : 'border-slate-400/20 bg-slate-400/10 text-slate-200 light:border-slate-300 light:bg-slate-100 light:text-slate-600' }} rounded-full border px-3 py-1 text-xs uppercase tracking-[0.25em]">
                                    {{ $template->is_active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-sm text-slate-400 light:text-slate-500">
                            Nenhum template encontrado para os filtros informados.
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $templates->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

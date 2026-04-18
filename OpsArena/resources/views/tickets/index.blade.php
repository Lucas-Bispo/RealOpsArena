<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300 light:text-cyan-700">OpsArena</p>
            <h2 class="mt-2 text-2xl font-semibold text-slate-100 light:text-slate-900">
                Meus Tickets
            </h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-6 light:border-slate-200 light:bg-white">
            <div class="overflow-hidden rounded-3xl border border-white/10 light:border-slate-200">
                <div class="grid grid-cols-[1.6fr,0.8fr,0.8fr,0.8fr,0.7fr] gap-4 border-b border-white/10 bg-white/5 px-5 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400 light:border-slate-200 light:bg-slate-50 light:text-slate-500">
                    <div>Título</div>
                    <div>Status</div>
                    <div>Dificuldade</div>
                    <div>Categoria</div>
                    <div>Ações</div>
                </div>

                @forelse ($tickets as $ticket)
                    <div class="grid grid-cols-[1.6fr,0.8fr,0.8fr,0.8fr,0.7fr] gap-4 border-b border-white/5 px-5 py-4 text-sm text-slate-200 last:border-b-0 light:border-slate-100 light:text-slate-700">
                        <div>
                            <div class="font-medium text-white light:text-slate-900">{{ $ticket->title }}</div>
                            <div class="mt-1 text-xs text-slate-400 light:text-slate-500">{{ $ticket->aws_service }}</div>
                        </div>
                        <div>{{ ucfirst($ticket->status->value) }}</div>
                        <div>{{ ucfirst($ticket->difficulty->value) }}</div>
                        <div>{{ strtoupper($ticket->category->value) }}</div>
                        <div>
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-cyan-300 hover:text-cyan-200">
                                Abrir
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-sm text-slate-400 light:text-slate-500">
                        Você ainda não possui tickets gerados.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $tickets->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

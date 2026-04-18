<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300 light:text-cyan-700">OpsArena</p>
            <h2 class="mt-2 text-2xl font-semibold text-slate-100 light:text-slate-900">
                Ticket Operacional
            </h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[1.4fr,0.9fr]">
            <section class="rounded-3xl border border-white/10 bg-slate-950/60 p-6 light:border-slate-200 light:bg-white">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs uppercase tracking-[0.25em] text-cyan-200 light:border-cyan-600/20 light:bg-cyan-50 light:text-cyan-700">
                        {{ strtoupper($ticket->category->value) }}
                    </span>
                    <span class="rounded-full border border-white/10 px-3 py-1 text-xs uppercase tracking-[0.25em] text-slate-300 light:border-slate-200 light:text-slate-600">
                        {{ ucfirst($ticket->difficulty->value) }}
                    </span>
                    <span class="rounded-full border border-white/10 px-3 py-1 text-xs uppercase tracking-[0.25em] text-slate-300 light:border-slate-200 light:text-slate-600">
                        {{ $ticket->aws_service }}
                    </span>
                </div>

                <h3 class="mt-5 text-2xl font-semibold text-white light:text-slate-900">{{ $ticket->title }}</h3>
                <p class="mt-5 leading-7 text-slate-300 light:text-slate-600">{{ $ticket->description }}</p>
            </section>

            <section class="space-y-6">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 light:border-slate-200 light:bg-white">
                    <h4 class="text-lg font-semibold text-white light:text-slate-900">Resumo</h4>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-400 light:text-slate-500">Status</dt>
                            <dd class="text-slate-100 light:text-slate-900">{{ ucfirst($ticket->status->value) }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-400 light:text-slate-500">Tentativas</dt>
                            <dd class="text-slate-100 light:text-slate-900">{{ $ticket->attempts_count }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-400 light:text-slate-500">Tempo gasto</dt>
                            <dd class="text-slate-100 light:text-slate-900">{{ $ticket->time_spent_seconds }}s</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-3xl border border-amber-400/20 bg-amber-400/10 p-6 light:border-amber-600/20 light:bg-amber-50">
                    <h4 class="text-lg font-semibold text-amber-100 light:text-amber-700">Próxima etapa</h4>
                    <p class="mt-3 text-sm leading-6 text-amber-50/90 light:text-amber-700/80">
                        A interface completa de resolução do ticket entra no próximo passo. Esta tela já organiza o contexto operacional e o histórico necessário para evoluirmos sem retrabalho.
                    </p>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

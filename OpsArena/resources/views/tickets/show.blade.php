@php
    $latestResponse = $ticket->responses->first();
    $feedback = session('response_feedback');
    $ticketLocked = in_array($ticket->status->value, ['resolved', 'failed'], true);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300 light:text-cyan-700">OpsArena</p>
            <h2 class="mt-2 text-2xl font-semibold text-slate-100 light:text-slate-900">
                Ticket Operacional
            </h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[1.2fr,0.8fr]">
            <section class="space-y-6">
                <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-6 light:border-slate-200 light:bg-white">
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
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 light:border-slate-200 light:bg-white">
                    <div class="flex items-center justify-between">
                        <h4 class="text-lg font-semibold text-white light:text-slate-900">Resolver ticket</h4>
                        <span class="rounded-full border border-white/10 px-3 py-1 text-xs uppercase tracking-[0.25em] text-slate-300 light:border-slate-200 light:text-slate-600">
                            {{ ucfirst($ticket->status->value) }}
                        </span>
                    </div>

                    @if ($feedback)
                        <div class="{{ $feedback['is_correct'] ? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-100 light:border-emerald-600/20 light:bg-emerald-50 light:text-emerald-700' : 'border-amber-400/20 bg-amber-400/10 text-amber-100 light:border-amber-600/20 light:bg-amber-50 light:text-amber-700' }} mt-5 rounded-2xl border p-4 text-sm">
                            <div class="font-semibold">Pontuação: {{ $feedback['score'] }}/100</div>
                            <p class="mt-2">{{ $feedback['feedback'] }}</p>
                        </div>
                    @endif

                    @if ($ticketLocked)
                        <div class="mt-5 rounded-2xl border border-white/10 bg-slate-950/60 p-4 text-sm text-slate-300 light:border-slate-200 light:bg-slate-50 light:text-slate-700">
                            Este ticket está encerrado para novas respostas.
                        </div>
                    @else
                        <form action="{{ route('tickets.responses.store', $ticket) }}" method="POST" class="mt-5 space-y-5">
                            @csrf

                            <div class="space-y-3">
                                <label class="text-sm font-medium text-slate-200 light:text-slate-700">Escolha a melhor resposta operacional</label>
                                @foreach ($answerOptions as $optionKey => $optionLabel)
                                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 transition hover:bg-white/5 light:border-slate-200 light:bg-slate-50 light:text-slate-700">
                                        <input type="radio" name="selected_option" value="{{ $optionKey }}" class="mt-1 border-white/20 bg-transparent text-cyan-400 focus:ring-cyan-400" @checked(old('selected_option') === $optionKey)>
                                        <span>
                                            <span class="font-semibold">{{ $optionKey }}</span>
                                            <span class="ml-2">{{ $optionLabel }}</span>
                                        </span>
                                    </label>
                                @endforeach
                                <x-input-error :messages="$errors->get('selected_option')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="command_text" :value="'Comandos AWS / CLI'" />
                                <textarea id="command_text" name="command_text" rows="4" class="mt-1 block w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-slate-100 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/30 light:border-slate-200 light:bg-slate-50 light:text-slate-900">{{ old('command_text') }}</textarea>
                                <x-input-error :messages="$errors->get('command_text')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="free_text_answer" :value="'Explicação da solução'" />
                                <textarea id="free_text_answer" name="free_text_answer" rows="5" class="mt-1 block w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-slate-100 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/30 light:border-slate-200 light:bg-slate-50 light:text-slate-900">{{ old('free_text_answer') }}</textarea>
                                <x-input-error :messages="$errors->get('free_text_answer')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="time_spent_seconds" :value="'Tempo gasto em segundos'" />
                                <x-text-input id="time_spent_seconds" name="time_spent_seconds" type="number" min="0" max="86400" class="mt-1 block w-full" :value="old('time_spent_seconds', 300)" />
                                <x-input-error :messages="$errors->get('time_spent_seconds')" class="mt-2" />
                            </div>

                            <x-primary-button>
                                Enviar resposta
                            </x-primary-button>
                        </form>
                    @endif
                </div>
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
                            <dt class="text-slate-400 light:text-slate-500">Melhor score</dt>
                            <dd class="text-slate-100 light:text-slate-900">{{ $ticket->score ?? 0 }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-400 light:text-slate-500">Tempo gasto</dt>
                            <dd class="text-slate-100 light:text-slate-900">{{ $ticket->time_spent_seconds }}s</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-6 light:border-slate-200 light:bg-white">
                    <h4 class="text-lg font-semibold text-white light:text-slate-900">Último feedback</h4>

                    @if ($latestResponse !== null)
                        <div class="mt-4 rounded-2xl border border-white/10 bg-white/5 p-4 light:border-slate-200 light:bg-slate-50">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-sm font-semibold text-white light:text-slate-900">Score {{ $latestResponse->score }}/100</span>
                                <span class="text-xs uppercase tracking-[0.25em] text-slate-400 light:text-slate-500">{{ $latestResponse->submitted_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-slate-300 light:text-slate-600">{{ $latestResponse->feedback }}</p>
                            <p class="mt-3 text-sm leading-6 text-slate-400 light:text-slate-500">{{ $latestResponse->explanation }}</p>
                        </div>
                    @else
                        <p class="mt-4 text-sm text-slate-400 light:text-slate-500">Nenhuma tentativa enviada ainda.</p>
                    @endif
                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-6 light:border-slate-200 light:bg-white">
                    <h4 class="text-lg font-semibold text-white light:text-slate-900">Histórico de tentativas</h4>

                    <div class="mt-4 space-y-3">
                        @forelse ($ticket->responses as $response)
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 light:border-slate-200 light:bg-slate-50">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sm font-semibold text-white light:text-slate-900">Tentativa #{{ $loop->iteration }}</span>
                                    <span class="text-xs uppercase tracking-[0.25em] text-slate-400 light:text-slate-500">{{ $response->score }}/100</span>
                                </div>
                                <p class="mt-2 text-sm text-slate-300 light:text-slate-600">{{ $response->feedback }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400 light:text-slate-500">O histórico aparecerá após a primeira submissão.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>

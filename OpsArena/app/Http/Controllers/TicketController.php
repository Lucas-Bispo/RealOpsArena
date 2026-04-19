<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Services\TicketGenerationServiceInterface;
use App\Enums\TaskCategory;
use App\Http\Requests\Ticket\GenerateRandomTicketRequest;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Handle ticket listing, generation, and detail rendering.
 */
class TicketController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected TicketGenerationServiceInterface $ticketGenerationService,
    ) {}

    /**
     * Display the authenticated user's ticket list.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('tickets.index', [
            'tickets' => $user->tickets()
                ->latest('generated_at')
                ->paginate(12),
        ]);
    }

    /**
     * Generate a new random ticket for the authenticated user.
     */
    public function store(GenerateRandomTicketRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $category = $request->validated('category');

        $ticket = $this->ticketGenerationService->generateForUser(
            $user,
            $category !== null ? TaskCategory::from($category) : null,
        );

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', 'Novo ticket gerado com sucesso.');
    }

    /**
     * Display the specified ticket if the user is authorized.
     */
    public function show(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        $ticket->load(['responses' => fn ($query) => $query->latest('submitted_at')]);

        $fallbackOptions = [
            'A' => 'Executar uma análise controlada, confirmar sinais do incidente e aplicar a correção com segurança.',
            'B' => 'Revisar a configuração do serviço AWS afetado e ajustar a causa raiz com menor impacto operacional.',
            'C' => 'Reiniciar ou reprovisionar recursos imediatamente, sem validar dependências ou impacto lateral.',
            'D' => 'Afrouxar controles de segurança para restaurar o serviço mais rápido e revisar depois.',
        ];

        return view('tickets.show', [
            'ticket' => $ticket,
            'answerOptions' => $ticket->expected_solution['options'] ?? $fallbackOptions,
        ]);
    }
}

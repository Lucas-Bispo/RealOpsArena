<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Services\TicketResolutionServiceInterface;
use App\Http\Requests\Ticket\StoreTicketResponseRequest;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

/**
 * Handle ticket answer submission and feedback redirects.
 */
class TicketResponseController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected TicketResolutionServiceInterface $ticketResolutionService,
    ) {}

    /**
     * Store a submitted answer for the specified ticket.
     */
    public function store(StoreTicketResponseRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('update', $ticket);

        /** @var User $user */
        $user = $request->user();

        $response = $this->ticketResolutionService->resolve($ticket, $user, $request->validated());

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('response_feedback', [
                'score' => $response->score,
                'is_correct' => $response->is_correct,
                'feedback' => $response->feedback,
            ]);
    }
}

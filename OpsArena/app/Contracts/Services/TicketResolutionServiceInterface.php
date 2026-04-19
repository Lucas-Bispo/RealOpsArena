<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Ticket;
use App\Models\TicketResponse;
use App\Models\User;

/**
 * Business contract for ticket answer evaluation and persistence.
 */
interface TicketResolutionServiceInterface
{
    /**
     * Evaluate and persist a submitted response for the provided ticket.
     *
     * @param  array<string, mixed>  $payload
     */
    public function resolve(Ticket $ticket, User $user, array $payload): TicketResponse;
}

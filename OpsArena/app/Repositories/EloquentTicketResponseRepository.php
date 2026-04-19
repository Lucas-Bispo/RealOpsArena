<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\TicketResponseRepositoryInterface;
use App\Models\Ticket;
use App\Models\TicketResponse;
use App\Models\User;

/**
 * Eloquent-backed repository for ticket responses.
 */
class EloquentTicketResponseRepository implements TicketResponseRepositoryInterface
{
    /**
     * Persist a new evaluated response for the provided ticket and user.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createForTicket(Ticket $ticket, User $user, array $attributes): TicketResponse
    {
        return TicketResponse::query()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            ...$attributes,
        ]);
    }
}

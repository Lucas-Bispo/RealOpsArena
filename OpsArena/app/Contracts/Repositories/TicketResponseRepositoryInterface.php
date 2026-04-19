<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Ticket;
use App\Models\TicketResponse;
use App\Models\User;

/**
 * Abstraction for ticket response persistence.
 */
interface TicketResponseRepositoryInterface
{
    /**
     * Persist a new evaluated response for the provided ticket and user.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createForTicket(Ticket $ticket, User $user, array $attributes): TicketResponse;
}

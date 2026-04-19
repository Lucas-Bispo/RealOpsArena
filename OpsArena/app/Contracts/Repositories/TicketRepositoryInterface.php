<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\TaskTemplate;
use App\Models\Ticket;
use App\Models\User;

/**
 * Abstraction for generated ticket persistence.
 */
interface TicketRepositoryInterface
{
    /**
     * Persist a generated ticket snapshot for the provided user.
     */
    public function createFromTemplate(User $user, TaskTemplate $taskTemplate): Ticket;

    /**
     * Persist runtime state changes after a ticket response is evaluated.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateRuntimeState(Ticket $ticket, array $attributes): Ticket;
}

<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Enums\TicketStatus;
use App\Models\TaskTemplate;
use App\Models\Ticket;
use App\Models\User;

/**
 * Eloquent-backed repository for generated tickets.
 */
class EloquentTicketRepository implements TicketRepositoryInterface
{
    /**
     * Persist a generated ticket snapshot for the provided user.
     */
    public function createFromTemplate(User $user, TaskTemplate $taskTemplate): Ticket
    {
        return Ticket::query()->create([
            'user_id' => $user->id,
            'task_template_id' => $taskTemplate->id,
            'category' => $taskTemplate->category,
            'difficulty' => $taskTemplate->difficulty,
            'aws_service' => $taskTemplate->aws_service,
            'title' => $taskTemplate->title,
            'description' => $taskTemplate->description,
            'expected_solution' => $taskTemplate->expected_solution,
            'tags' => $taskTemplate->tags,
            'status' => TicketStatus::OPEN,
            'generated_at' => now(),
        ]);
    }

    /**
     * Persist runtime state changes after a ticket response is evaluated.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateRuntimeState(Ticket $ticket, array $attributes): Ticket
    {
        $ticket->fill($attributes);
        $ticket->save();

        return $ticket->refresh();
    }
}

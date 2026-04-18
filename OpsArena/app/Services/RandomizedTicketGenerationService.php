<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\TaskTemplateRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Services\TicketGenerationServiceInterface;
use App\Enums\TaskCategory;
use App\Models\Ticket;
use App\Models\User;
use DomainException;

/**
 * Service that encapsulates the business rules for ticket generation.
 */
class RandomizedTicketGenerationService implements TicketGenerationServiceInterface
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected TaskTemplateRepositoryInterface $taskTemplateRepository,
        protected TicketRepositoryInterface $ticketRepository,
    ) {}

    /**
     * Generate and persist a weighted random ticket for a user.
     */
    public function generateForUser(User $user, ?TaskCategory $category = null): Ticket
    {
        $template = $this->taskTemplateRepository->getWeightedRandomTemplate($category);

        if ($template === null) {
            throw new DomainException('No active task template is available for the requested filters.');
        }

        return $this->ticketRepository->createFromTemplate($user, $template);
    }
}

<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Enums\TaskCategory;
use App\Models\Ticket;
use App\Models\User;

/**
 * Business contract for random ticket generation.
 */
interface TicketGenerationServiceInterface
{
    /**
     * Generate and persist a weighted random ticket for a user.
     */
    public function generateForUser(User $user, ?TaskCategory $category = null): Ticket;
}

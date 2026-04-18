<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\User;

/**
 * Business contract for assembling the authenticated dashboard data.
 */
interface DashboardServiceInterface
{
    /**
     * Build the dashboard payload for the provided user.
     *
     * @return array<string, mixed>
     */
    public function buildForUser(User $user, ?string $category = null, ?string $difficulty = null): array;
}

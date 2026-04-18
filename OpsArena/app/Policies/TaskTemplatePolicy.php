<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TaskTemplate;
use App\Models\User;

/**
 * Authorization policy for task template management.
 */
class TaskTemplatePolicy
{
    /**
     * Determine whether the user can view the templates listing.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can inspect a specific template.
     */
    public function view(User $user, TaskTemplate $taskTemplate): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can create templates.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the template.
     */
    public function update(User $user, TaskTemplate $taskTemplate): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the template.
     */
    public function delete(User $user, TaskTemplate $taskTemplate): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the template.
     */
    public function restore(User $user, TaskTemplate $taskTemplate): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the template.
     */
    public function forceDelete(User $user, TaskTemplate $taskTemplate): bool
    {
        return $user->isAdmin();
    }
}

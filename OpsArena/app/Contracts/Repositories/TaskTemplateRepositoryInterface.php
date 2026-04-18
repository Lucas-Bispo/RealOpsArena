<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Enums\DifficultyLevel;
use App\Enums\TaskCategory;
use App\Models\TaskTemplate;
use Illuminate\Support\Collection;

/**
 * Abstraction for task template persistence and selection.
 */
interface TaskTemplateRepositoryInterface
{
    /**
     * Retrieve active templates filtered by category and optional difficulty.
     *
     * @return Collection<int, TaskTemplate>
     */
    public function getActiveTemplatesByCategory(
        TaskCategory $category,
        ?DifficultyLevel $difficulty = null
    ): Collection;

    /**
     * Select a weighted random active template for ticket generation.
     */
    public function getWeightedRandomTemplate(?TaskCategory $category = null): ?TaskTemplate;
}

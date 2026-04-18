<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\TaskTemplateRepositoryInterface;
use App\Enums\DifficultyLevel;
use App\Enums\TaskCategory;
use App\Models\TaskTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Eloquent-backed repository for task templates.
 */
class EloquentTaskTemplateRepository implements TaskTemplateRepositoryInterface
{
    /**
     * Retrieve active templates filtered by category and optional difficulty.
     *
     * @return Collection<int, TaskTemplate>
     */
    public function getActiveTemplatesByCategory(
        TaskCategory $category,
        ?DifficultyLevel $difficulty = null
    ): Collection {
        /** @var Collection<int, TaskTemplate> $templates */
        $templates = $this->baseQuery()
            ->where('category', $category->value)
            ->when(
                $difficulty !== null,
                static fn (Builder $query): Builder => $query->where('difficulty', $difficulty?->value)
            )
            ->orderBy('title')
            ->get();

        return $templates;
    }

    /**
     * Select a weighted random active template for ticket generation.
     */
    public function getWeightedRandomTemplate(?TaskCategory $category = null): ?TaskTemplate
    {
        /** @var Collection<int, TaskTemplate> $templates */
        $templates = $this->baseQuery()
            ->when(
                $category !== null,
                static fn (Builder $query): Builder => $query->where('category', $category?->value)
            )
            ->get();

        if ($templates->isEmpty()) {
            return null;
        }

        $weightedPool = $templates->flatMap(
            static function (TaskTemplate $template): array {
                $weight = match ($template->difficulty) {
                    DifficultyLevel::EASY => 8,
                    DifficultyLevel::MEDIUM => 5,
                    DifficultyLevel::HARD => 3,
                    DifficultyLevel::EXPERT => 1,
                };

                return array_fill(0, $weight, $template);
            }
        );

        return $weightedPool->random();
    }

    /**
     * Build the reusable active templates query.
     *
     * @return Builder<TaskTemplate>
     */
    protected function baseQuery(): Builder
    {
        return TaskTemplate::query()
            ->where('is_active', true);
    }
}

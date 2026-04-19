<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\TemplateManagementServiceInterface;
use App\Enums\DifficultyLevel;
use App\Enums\TaskCategory;
use App\Models\TaskTemplate;
use Illuminate\Database\Eloquent\Builder;

/**
 * Service responsible for assembling the admin template management view model.
 */
class TemplateManagementService implements TemplateManagementServiceInterface
{
    /**
     * Build the template management payload with filters and summary stats.
     *
     * @return array<string, mixed>
     */
    public function buildIndexPayload(?string $category = null, ?string $difficulty = null, ?string $status = null): array
    {
        $baseQuery = TaskTemplate::query();
        $filteredQuery = $this->applyFilters(clone $baseQuery, $category, $difficulty, $status);

        return [
            'stats' => [
                'total_templates' => (clone $baseQuery)->count(),
                'active_templates' => (clone $baseQuery)->where('is_active', true)->count(),
                'inactive_templates' => (clone $baseQuery)->where('is_active', false)->count(),
                'expert_templates' => (clone $baseQuery)->where('difficulty', DifficultyLevel::EXPERT->value)->count(),
            ],
            'filters' => [
                'selected_category' => $category,
                'selected_difficulty' => $difficulty,
                'selected_status' => $status,
                'categories' => TaskCategory::cases(),
                'difficulties' => DifficultyLevel::cases(),
            ],
            'templates' => $filteredQuery
                ->latest('updated_at')
                ->paginate(12)
                ->withQueryString(),
        ];
    }

    /**
     * Apply admin filters to the template query.
     *
     * @param  Builder<TaskTemplate>  $query
     * @return Builder<TaskTemplate>
     */
    protected function applyFilters(Builder $query, ?string $category, ?string $difficulty, ?string $status): Builder
    {
        return $query
            ->when($category !== null, static fn (Builder $builder): Builder => $builder->where('category', $category))
            ->when($difficulty !== null, static fn (Builder $builder): Builder => $builder->where('difficulty', $difficulty))
            ->when(
                $status !== null,
                static fn (Builder $builder): Builder => $builder->where('is_active', $status === 'active')
            );
    }
}

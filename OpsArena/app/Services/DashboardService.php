<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\DashboardServiceInterface;
use App\Enums\DifficultyLevel;
use App\Enums\TaskCategory;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Service responsible for assembling dashboard statistics and listings.
 */
class DashboardService implements DashboardServiceInterface
{
    /**
     * Build the dashboard payload for the provided user.
     *
     * @return array<string, mixed>
     */
    public function buildForUser(User $user, ?string $category = null, ?string $difficulty = null): array
    {
        $baseQuery = Ticket::query()->whereBelongsTo($user);
        $filteredQuery = $this->applyFilters(clone $baseQuery, $category, $difficulty);

        $openTickets = (clone $baseQuery)
            ->where('status', TicketStatus::OPEN->value)
            ->count();

        $resolvedToday = (clone $baseQuery)
            ->whereDate('resolved_at', now()->toDateString())
            ->count();

        $correctResponses = $user->ticketResponses()
            ->where('is_correct', true)
            ->count();

        $totalResponses = $user->ticketResponses()->count();

        return [
            'stats' => [
                'open_tickets' => $openTickets,
                'resolved_today' => $resolvedToday,
                'accuracy_rate' => $totalResponses > 0 ? (int) round(($correctResponses / $totalResponses) * 100) : 0,
                'current_level' => $this->determineCurrentLevel((clone $baseQuery)->count()),
            ],
            'filters' => [
                'selected_category' => $category,
                'selected_difficulty' => $difficulty,
                'categories' => TaskCategory::cases(),
                'difficulties' => DifficultyLevel::cases(),
            ],
            'recent_tickets' => $filteredQuery
                ->latest('generated_at')
                ->limit(8)
                ->get(),
        ];
    }

    /**
     * Apply dashboard filters to the provided query.
     *
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    protected function applyFilters(Builder $query, ?string $category, ?string $difficulty): Builder
    {
        return $query
            ->when($category !== null, static fn (Builder $builder): Builder => $builder->where('category', $category))
            ->when($difficulty !== null, static fn (Builder $builder): Builder => $builder->where('difficulty', $difficulty));
    }

    /**
     * Determine the current progression label for the user.
     */
    protected function determineCurrentLevel(int $generatedTickets): string
    {
        return match (true) {
            $generatedTickets >= 50 => 'Expert',
            $generatedTickets >= 25 => 'Advanced',
            $generatedTickets >= 10 => 'Intermediate',
            default => 'Starter',
        };
    }
}

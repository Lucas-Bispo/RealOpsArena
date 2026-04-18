<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DifficultyLevel;
use App\Enums\TaskCategory;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Runtime ticket instance generated for a specific user.
 *
 * The entity duplicates template content intentionally so future template
 * edits do not change historical tickets that users already solved.
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $task_template_id
 * @property TaskCategory $category
 * @property DifficultyLevel $difficulty
 * @property string $aws_service
 * @property string $title
 * @property string $description
 * @property array<string, mixed> $expected_solution
 * @property array<int, string>|null $tags
 * @property TicketStatus $status
 * @property int $attempts_count
 * @property int $max_score
 * @property int|null $score
 * @property int $time_spent_seconds
 * @property Carbon $generated_at
 * @property Carbon|null $answered_at
 * @property Carbon|null $resolved_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Ticket extends Model
{
    /**
     * Mass assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'task_template_id',
        'category',
        'difficulty',
        'aws_service',
        'title',
        'description',
        'expected_solution',
        'tags',
        'status',
        'attempts_count',
        'max_score',
        'score',
        'time_spent_seconds',
        'generated_at',
        'answered_at',
        'resolved_at',
    ];

    /**
     * Get the model attribute casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => TaskCategory::class,
            'difficulty' => DifficultyLevel::class,
            'expected_solution' => 'array',
            'tags' => 'array',
            'status' => TicketStatus::class,
            'generated_at' => 'datetime',
            'answered_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * Get the owner of the ticket.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the original template used to create the ticket.
     *
     * @return BelongsTo<TaskTemplate, $this>
     */
    public function taskTemplate(): BelongsTo
    {
        return $this->belongsTo(TaskTemplate::class);
    }

    /**
     * Get the answer attempts for the ticket.
     *
     * @return HasMany<TicketResponse, $this>
     */
    public function responses(): HasMany
    {
        return $this->hasMany(TicketResponse::class);
    }
}

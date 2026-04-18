<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Historical attempt submitted while solving a ticket.
 *
 * The audit-friendly structure is intentionally verbose because later
 * analytics and review features depend on preserved submission context.
 *
 * @property int $id
 * @property int $ticket_id
 * @property int $user_id
 * @property string|null $selected_option
 * @property string|null $command_text
 * @property string|null $free_text_answer
 * @property array<string, mixed>|null $evaluation_metadata
 * @property bool $is_correct
 * @property int $score
 * @property int $time_spent_seconds
 * @property string $feedback
 * @property string $explanation
 * @property Carbon $submitted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class TicketResponse extends Model
{
    /**
     * Mass assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'ticket_id',
        'user_id',
        'selected_option',
        'command_text',
        'free_text_answer',
        'evaluation_metadata',
        'is_correct',
        'score',
        'time_spent_seconds',
        'feedback',
        'explanation',
        'submitted_at',
    ];

    /**
     * Get the model attribute casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'evaluation_metadata' => 'array',
            'is_correct' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Get the ticket associated with the response.
     *
     * @return BelongsTo<Ticket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Get the user who submitted the response.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

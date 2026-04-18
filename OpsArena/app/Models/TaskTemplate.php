<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DifficultyLevel;
use App\Enums\TaskCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Canonical task template used as the source for random ticket generation.
 *
 * Templates stay independently manageable, while generated tickets store
 * snapshots to preserve historical accuracy for scoring and analytics.
 *
 * @property int $id
 * @property TaskCategory $category
 * @property DifficultyLevel $difficulty
 * @property string $aws_service
 * @property string $title
 * @property string $description
 * @property array<string, mixed> $expected_solution
 * @property array<int, string>|null $tags
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class TaskTemplate extends Model
{
    /**
     * Mass assignable attributes.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category',
        'difficulty',
        'aws_service',
        'title',
        'description',
        'expected_solution',
        'tags',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get every generated ticket created from the template.
     *
     * @return HasMany<Ticket, $this>
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}

<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Supported ticket difficulty levels.
 */
enum DifficultyLevel: string
{
    case EASY = 'easy';
    case MEDIUM = 'medium';
    case HARD = 'hard';
    case EXPERT = 'expert';
}

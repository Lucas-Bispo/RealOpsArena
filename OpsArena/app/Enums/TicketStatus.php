<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Supported ticket lifecycle states.
 */
enum TicketStatus: string
{
    case OPEN = 'open';
    case IN_REVIEW = 'in_review';
    case RESOLVED = 'resolved';
    case FAILED = 'failed';
}

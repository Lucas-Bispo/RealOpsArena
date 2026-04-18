<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Supported ticket categories.
 */
enum TaskCategory: string
{
    case SYSOPS = 'sysops';
    case DEVOPS = 'devops';
    case DATAOPS = 'dataops';
}

<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Supported application roles.
 */
enum UserRole: string
{
    case STUDENT = 'student';
    case ADMIN = 'admin';
}

<?php

declare(strict_types=1);

namespace App\Contracts\Services;

/**
 * Business contract for the admin template management dashboard.
 */
interface TemplateManagementServiceInterface
{
    /**
     * Build the template management payload with filters and summary stats.
     *
     * @return array<string, mixed>
     */
    public function buildIndexPayload(?string $category = null, ?string $difficulty = null, ?string $status = null): array;
}

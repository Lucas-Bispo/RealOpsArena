<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Services\DashboardServiceInterface;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Display the main helpdesk dashboard for authenticated users.
 */
class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected DashboardServiceInterface $dashboardService,
    ) {}

    /**
     * Show the dashboard page with aggregated ticket data.
     */
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('dashboard', [
            'dashboardData' => $this->dashboardService->buildForUser(
                $user,
                $request->string('category')->toString() ?: null,
                $request->string('difficulty')->toString() ?: null,
            ),
        ]);
    }
}

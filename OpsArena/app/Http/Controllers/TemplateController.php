<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Services\TemplateManagementServiceInterface;
use App\Models\TaskTemplate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Handle template management pages for administrators.
 */
class TemplateController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected TemplateManagementServiceInterface $templateManagementService,
    ) {}

    /**
     * Display the admin template listing.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', TaskTemplate::class);

        return view('templates.index', [
            'templateData' => $this->templateManagementService->buildIndexPayload(
                $request->string('category')->toString() ?: null,
                $request->string('difficulty')->toString() ?: null,
                $request->string('status')->toString() ?: null,
            ),
        ]);
    }
}

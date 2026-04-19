<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\ApplicationActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Receive client-side interaction beacons for debugging and QA.
 */
class InteractionTraceController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected ApplicationActivityLogger $activityLogger,
    ) {}

    /**
     * Persist a click interaction sent by the frontend.
     */
    public function store(Request $request): JsonResponse
    {
        if (! config('app.debug')) {
            return response()->json(['accepted' => false], 403);
        }

        $payload = $request->validate([
            'event_type' => ['required', 'string', 'max:50'],
            'tag' => ['nullable', 'string', 'max:50'],
            'text' => ['nullable', 'string', 'max:300'],
            'href' => ['nullable', 'string', 'max:1000'],
            'id' => ['nullable', 'string', 'max:100'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['string', 'max:100'],
            'path' => ['nullable', 'string', 'max:1000'],
        ]);

        $payload['user_id'] = $request->user()?->getAuthIdentifier();
        $payload['session_id'] = $request->hasSession() ? $request->session()->getId() : null;

        $this->activityLogger->logDiagnostic('ui_interaction', $payload);

        return response()->json(['accepted' => true]);
    }
}

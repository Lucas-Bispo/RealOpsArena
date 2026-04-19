<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\ApplicationActivityLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Log every HTTP interaction that reaches the Laravel application.
 */
class RequestActivityLogger
{
    /**
     * Create a new middleware instance.
     */
    public function __construct(
        protected ApplicationActivityLogger $activityLogger,
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $this->activityLogger->logRequest($request, $response);

        return $response;
    }
}

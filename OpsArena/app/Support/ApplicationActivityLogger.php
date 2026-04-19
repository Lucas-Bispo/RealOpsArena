<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Persist application interaction traces into a plain text file.
 */
class ApplicationActivityLogger
{
    /**
     * Relative trace file path.
     */
    protected const LOG_FILE = 'logs/application-trace.txt';

    /**
     * Persist an HTTP interaction entry.
     */
    public function logRequest(Request $request, Response $response): void
    {
        $this->writeLine('http_request', [
            'method' => $request->method(),
            'path' => '/'.$request->path(),
            'full_url' => $request->fullUrl(),
            'route_name' => $request->route()?->getName(),
            'status_code' => $response->getStatusCode(),
            'ip' => $request->ip(),
            'user_id' => $request->user()?->getAuthIdentifier(),
            'session_id' => $request->hasSession() ? $request->session()->getId() : null,
            'referer' => $request->headers->get('referer'),
            'payload' => $this->sanitizeArray($request->except(['_token'])),
        ]);
    }

    /**
     * Persist an authentication lifecycle entry.
     *
     * @param  array<string, mixed>  $context
     */
    public function logAuthEvent(string $event, array $context = []): void
    {
        $this->writeLine($event, $this->sanitizeArray($context));
    }

    /**
     * Persist an exception entry.
     */
    public function logException(Throwable $throwable, ?Request $request = null): void
    {
        $this->writeLine('exception', [
            'message' => $throwable->getMessage(),
            'type' => $throwable::class,
            'path' => $request !== null ? '/'.$request->path() : null,
            'route_name' => $request?->route()?->getName(),
            'user_id' => $request?->user()?->getAuthIdentifier(),
        ]);
    }

    /**
     * Persist a custom diagnostic entry.
     *
     * @param  array<string, mixed>  $context
     */
    public function logDiagnostic(string $event, array $context = []): void
    {
        $this->writeLine($event, $this->sanitizeArray($context));
    }

    /**
     * Write one trace line into the text file.
     *
     * @param  array<string, mixed>  $context
     */
    protected function writeLine(string $event, array $context): void
    {
        $path = storage_path(self::LOG_FILE);

        File::ensureDirectoryExists(dirname($path));

        File::append($path, json_encode([
            'timestamp' => now()->toIso8601String(),
            'event' => $event,
            'context' => $context,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).PHP_EOL);
    }

    /**
     * Sanitize payloads before persisting them to disk.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function sanitizeArray(array $payload): array
    {
        $sanitized = [];

        foreach ($payload as $key => $value) {
            $normalizedKey = strtolower((string) $key);

            if (in_array($normalizedKey, ['password', 'password_confirmation', 'current_password'], true)) {
                $sanitized[$key] = '***redacted***';

                continue;
            }

            if (is_array($value)) {
                $sanitized[$key] = $this->sanitizeArray($value);

                continue;
            }

            if (is_string($value)) {
                $sanitized[$key] = mb_strimwidth($value, 0, 500, '...');

                continue;
            }

            $sanitized[$key] = $value;
        }

        return $sanitized;
    }
}

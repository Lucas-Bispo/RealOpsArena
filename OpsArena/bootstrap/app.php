<?php

use App\Http\Middleware\RequestActivityLogger;
use App\Support\ApplicationActivityLogger;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            RequestActivityLogger::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (Throwable $throwable): void {
            app(ApplicationActivityLogger::class)->logException(
                $throwable,
                app()->bound('request') ? app(Request::class) : null,
            );
        });
    })->create();

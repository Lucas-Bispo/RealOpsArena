<?php

declare(strict_types=1);
use App\Support\ApplicationActivityLogger;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

try {
    DB::connection()->getPdo();

    app(ApplicationActivityLogger::class)->logDiagnostic('database_connection_success', [
        'connection' => config('database.default'),
    ]);

    fwrite(STDOUT, "database connection ok\n");
} catch (Throwable $throwable) {
    app(ApplicationActivityLogger::class)->logException($throwable);

    fwrite(STDOUT, $throwable->getMessage()."\n");
    exit(1);
}

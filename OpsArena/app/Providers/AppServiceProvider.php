<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Repositories\TaskTemplateRepositoryInterface;
use App\Contracts\Repositories\TicketRepositoryInterface;
use App\Contracts\Repositories\TicketResponseRepositoryInterface;
use App\Contracts\Services\DashboardServiceInterface;
use App\Contracts\Services\TemplateManagementServiceInterface;
use App\Contracts\Services\TicketGenerationServiceInterface;
use App\Contracts\Services\TicketResolutionServiceInterface;
use App\Models\TaskTemplate;
use App\Models\Ticket;
use App\Policies\TaskTemplatePolicy;
use App\Policies\TicketPolicy;
use App\Repositories\EloquentTaskTemplateRepository;
use App\Repositories\EloquentTicketRepository;
use App\Repositories\EloquentTicketResponseRepository;
use App\Services\DashboardService;
use App\Services\RandomizedTicketGenerationService;
use App\Services\TemplateManagementService;
use App\Services\TicketResolutionService;
use App\Support\ApplicationActivityLogger;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

/**
 * Application-wide service container and security bootstrapping.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        $this->app->bind(TaskTemplateRepositoryInterface::class, EloquentTaskTemplateRepository::class);
        $this->app->bind(TicketRepositoryInterface::class, EloquentTicketRepository::class);
        $this->app->bind(TicketResponseRepositoryInterface::class, EloquentTicketResponseRepository::class);
        $this->app->bind(DashboardServiceInterface::class, DashboardService::class);
        $this->app->bind(TemplateManagementServiceInterface::class, TemplateManagementService::class);
        $this->app->bind(TicketGenerationServiceInterface::class, RandomizedTicketGenerationService::class);
        $this->app->bind(TicketResolutionServiceInterface::class, TicketResolutionService::class);
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            app(ApplicationActivityLogger::class)->logAuthEvent('auth_login_success', [
                'user_id' => $event->user->getAuthIdentifier(),
                'email' => $event->user->email ?? null,
                'remember' => $event->remember,
            ]);
        });

        Event::listen(Failed::class, function (Failed $event): void {
            app(ApplicationActivityLogger::class)->logAuthEvent('auth_login_failed', [
                'guard' => $event->guard,
                'email' => $event->credentials['email'] ?? null,
            ]);
        });

        Event::listen(Logout::class, function (Logout $event): void {
            app(ApplicationActivityLogger::class)->logAuthEvent('auth_logout', [
                'user_id' => $event->user->getAuthIdentifier(),
                'email' => $event->user->email ?? null,
            ]);
        });

        Event::listen(Registered::class, function (Registered $event): void {
            app(ApplicationActivityLogger::class)->logAuthEvent('auth_registered', [
                'user_id' => $event->user->getAuthIdentifier(),
                'email' => $event->user->email ?? null,
            ]);
        });

        Gate::policy(TaskTemplate::class, TaskTemplatePolicy::class);
        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::define('manage-templates', static fn ($user): bool => $user->isAdmin());

        RateLimiter::for('register', static function (Request $request): Limit {
            return Limit::perMinute(5)->by(Str::lower((string) $request->input('email')).'|'.$request->ip());
        });

        RateLimiter::for('ticket-generation', static function (Request $request): Limit {
            $identifier = $request->user()?->id ?? $request->ip();

            return Limit::perMinute(12)->by((string) $identifier);
        });
    }
}

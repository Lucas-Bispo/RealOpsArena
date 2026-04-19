<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InteractionTraceController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketResponseController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::post('activity/click', [InteractionTraceController::class, 'store'])
    ->middleware('throttle:120,1')
    ->name('activity.click');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('tickets/generate', [TicketController::class, 'store'])
        ->middleware('throttle:ticket-generation')
        ->name('tickets.generate');
    Route::get('tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('tickets/{ticket}/responses', [TicketResponseController::class, 'store'])->name('tickets.responses.store');

    Route::get('templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::view('profile', 'profile')->name('profile');
});

require __DIR__.'/auth.php';

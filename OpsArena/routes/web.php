<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('tickets/generate', [TicketController::class, 'store'])
        ->middleware('throttle:ticket-generation')
        ->name('tickets.generate');
    Route::get('tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    Route::view('templates', 'templates.index')->name('templates.index');
    Route::view('profile', 'profile')->name('profile');
});

require __DIR__.'/auth.php';

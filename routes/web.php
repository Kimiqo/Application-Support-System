<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('daily-tracker.index')
        : redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return redirect()->route('daily-tracker.index');
    })->name('dashboard');

    // Activities — 30 writes/min per user
    Route::resource('activities', \App\Http\Controllers\ActivityController::class)
        ->except(['show'])
        ->middleware(['throttle:30,1']);

    // Activity updates — 15 writes/min per user (log submissions)
    Route::get('activity-updates/create', [\App\Http\Controllers\ActivityUpdateController::class, 'create'])
        ->name('activity-updates.create');
    Route::post('activity-updates', [\App\Http\Controllers\ActivityUpdateController::class, 'store'])
        ->name('activity-updates.store')
        ->middleware(['throttle:15,1']);

    Route::redirect('handover', 'daily-tracker');

    Route::get('daily-tracker', [\App\Http\Controllers\HandoverController::class, 'index'])
        ->name('daily-tracker.index');

    Route::get('reports', [\App\Http\Controllers\ReportsController::class, 'index'])
        ->name('reports.index');

    Route::get('team', [\App\Http\Controllers\TeamController::class, 'index'])
        ->name('team.index');
});

require __DIR__.'/settings.php';

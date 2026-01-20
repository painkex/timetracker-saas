<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TimeEntryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StatisticsController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Clients
    Route::resource('clients', ClientController::class);

    // Projects
    Route::resource('projects', ProjectController::class);

    // Time Entries
    Route::resource('time-entries', TimeEntryController::class);
    Route::post('/time-entries/start-timer', [TimeEntryController::class, 'startTimer'])->name('time-entries.start-timer');
    Route::post('/time-entries/{timeEntry}/stop-timer', [TimeEntryController::class, 'stopTimer'])->name('time-entries.stop-timer');

    // Invoices
    Route::resource('invoices', InvoiceController::class);
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'generatePDF'])->name('invoices.pdf');

    // Statistics
    Route::get('/api/statistics/dashboard', [StatisticsController::class, 'dashboard'])->name('statistics.dashboard');
    Route::get('/api/statistics/projects', [StatisticsController::class, 'projectStats'])->name('statistics.projects');
    Route::get('/api/statistics/timeline', [StatisticsController::class, 'timelineStats'])->name('statistics.timeline');
});

require __DIR__ . '/auth.php';

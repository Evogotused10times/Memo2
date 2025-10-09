<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public controllers
use App\Http\Controllers\PublicController;
// ⬇️ Your file is inside Admin, so alias it for public use:
use App\Http\Controllers\Admin\ApplicationController as PublicApplyController;

// Admin controllers
use App\Http\Controllers\Admin\ApplicationAdminController;
use App\Http\Controllers\Admin\PlotAdminController;
use App\Http\Controllers\Admin\ReservationAdminController;

// Auth
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\PlotController;

/* Public */
Route::get('/', [PublicController::class, 'Landing'])->name('landing');
Route::get('/Public/Apply',  [PublicApplyController::class, 'create'])->name('apply.create');
Route::post('/Public/Apply', [PublicApplyController::class, 'store'])->name('apply.store');

/* Auth */
Route::get('/login',  [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.attempt');
Route::match(['post','get'], '/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

/* Admin */
Route::prefix('admin')->as('admin.')->middleware(['auth','verified','admin'])->group(function () {
    Route::get('/', [ApplicationAdminController::class, 'index'])->name('dashboard');

    // Applications
    Route::get('/applications',                  [ApplicationAdminController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}',    [ApplicationAdminController::class, 'show'])->name('applications.show');
    Route::post('/applications',                 [ApplicationAdminController::class, 'store'])->name('applications.store');
    Route::patch('/applications/{application}',  [ApplicationAdminController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{application}', [ApplicationAdminController::class, 'destroy'])->name('applications.destroy');

    // Approve / Deny
    Route::post('/applications/{application}/approved', [ApplicationAdminController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{application}/denied',   [ApplicationAdminController::class, 'deny'])->name('applications.deny');

    // Reservations
    Route::get('/reservations',                        [ReservationAdminController::class, 'index'])->name('reservations.index');
    Route::post('/reservations',                       [ReservationAdminController::class, 'store'])->name('reservations.store');
    Route::patch('/reservations/{reservation}/status', [ReservationAdminController::class, 'updateStatus'])->name('reservations.status');
    Route::delete('/reservations/{reservation}',       [ReservationAdminController::class, 'destroy'])->name('reservations.destroy');

    // Plots
    // Page to add a plot
Route::get('/plots/create', function () {
    return Inertia::render('Admin/AddPlot');
})->name('plots.create');
    Route::get('/plots',          [PlotAdminController::class, 'index'])->name('plots.index');
    Route::post('/plots/import',  [PlotAdminController::class, 'import'])->name('plots.import');
    Route::post('/plots',         [PlotAdminController::class, 'store'])->name('plots.store');
    Route::patch('/plots/{plot}', [PlotAdminController::class, 'update'])->name('plots.update');
    Route::delete('/plots/{plot}',[PlotAdminController::class, 'destroy'])->name('plots.destroy');

    // Map
    Route::get('/map', fn () => Inertia::render('Admin/MapView'))->name('map');
     Route::get('/map-gl', [MapController::class, 'showGL'])->name('map.gl');
});


// For code that redirects to route('dashboard')
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))->name('dashboard');

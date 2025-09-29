<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\ApplicationAdminController;
use App\Http\Controllers\Admin\PlotAdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Inertia\Inertia;

Route::get('/', [PublicController::class,'Landing'])->name('landing');
Route::get('/Public/Apply', [ApplicationController::class, 'create'])->name('apply.create');
Route::post('/Public/Apply', [ApplicationController::class, 'store'])->name('apply.store');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Logout
Route::match(['post', 'get'], '/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

// admin (auth middleware)
Route::middleware(['auth', 'verified'])->group(function() {
    Route::get('/dashboard', [ApplicationAdminController::class,'index'])->name('admin.dashboard');
    Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/applications', [ApplicationAdminController::class, 'index'])->name('admin.applications.index');
    Route::get('/applications/{application}', [ApplicationAdminController::class, 'show'])->name('admin.applications.show');
    Route::post('/applications', [ApplicationAdminController::class,'store'])->name('admin.applications.store');
    Route::patch('/applications/{application}', [ApplicationAdminController::class,'update'])->name('admin.applications.update');
    Route::delete('/applications/{application}', [ApplicationAdminController::class,'destroy'])->name('admin.applications.destroy');

    // approve & deny routes
    Route::post('/applications/{application}/approved', [ApplicationAdminController::class, 'approve'])->name('admin.applications.approve');
    Route::post('/applications/{application}/denied', [ApplicationAdminController::class, 'deny'])->name('admin.applications.deny');
});
    Route::post('/applications/{application}/status', [ApplicationAdminController::class, 'updateStatus'])
     ->name('applications.updateStatus');
    Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/map', function () {
        return Inertia::render('Admin/MapView');
    })->name('admin.map');
});

    // plots
    Route::get('/plots', [PlotAdminController::class,'index'])->name('admin.plots.index'); // returns data + page
    Route::post('/plots/import', [PlotAdminController::class,'import'])->name('admin.plots.import'); // import geojson/csv
    Route::post('/plots', [PlotAdminController::class,'store'])->name('admin.plots.store');
    Route::patch('/plots/{plot}', [PlotAdminController::class,'update'])->name('admin.plots.update');
    Route::delete('/plots/{plot}', [PlotAdminController::class,'destroy'])->name('admin.plots.destroy');
    });
require __DIR__.'/auth.php';

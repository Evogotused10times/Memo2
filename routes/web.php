<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\ApplicationAdminController;
use App\Http\Controllers\Admin\PlotAdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Inertia\Inertia;

Route::get('/', [PublicController::class,'landing'])->name('landing');
Route::get('/Public/Apply', [ApplicationController::class, 'create'])->name('apply.create');
Route::post('/Public/Apply', [ApplicationController::class, 'store'])->name('apply.store');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

// admin (auth middleware)
Route::middleware(['auth', 'verified'])->group(function() {
    Route::prefix('admin')->middleware(['auth'])->group(function(){
    Route::get('/', [ApplicationAdminController::class,'index'])->name('admin.dashboard');
    Route::get('/applications', [ApplicationAdminController::class,'index'])->name('admin.apps.index');
    Route::get('/applications/{application}', [ApplicationAdminController::class,'show'])->name('admin.apps.show');
    Route::post('/applications/{application}/approve', [ApplicationAdminController::class,'approve'])->name('admin.apps.approve');
    Route::post('/applications/{application}/deny', [ApplicationAdminController::class,'deny'])->name('admin.apps.deny');

    // plots
    Route::get('/plots', [PlotAdminController::class,'index'])->name('admin.plots.index'); // returns data + page
    Route::post('/plots/import', [PlotAdminController::class,'import'])->name('admin.plots.import'); // import geojson/csv
    Route::post('/plots', [PlotAdminController::class,'store'])->name('admin.plots.store');
    Route::patch('/plots/{plot}', [PlotAdminController::class,'update'])->name('admin.plots.update');
    Route::delete('/plots/{plot}', [PlotAdminController::class,'destroy'])->name('admin.plots.destroy');
    });
});
require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return view('test');
});

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/price-book', [DashboardController::class, 'priceBook'])->name('price-book');
Route::get('/projects', [DashboardController::class, 'projects'])->name('projects');
Route::get('/insights', [DashboardController::class, 'insights'])->name('insights');

// Import routes
Route::get('/import', [App\Http\Controllers\ImportController::class, 'index'])->name('import');
Route::post('/import', [App\Http\Controllers\ImportController::class, 'import'])->name('import.process');

// Include auth routes
require __DIR__.'/auth.php';

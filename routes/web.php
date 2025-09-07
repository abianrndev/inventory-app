<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Reports route
Route::get('/reports', [DashboardController::class, 'reports'])
    ->middleware(['auth', 'verified'])
    ->name('reports');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Products routes
    Route::resource('products', ProductController::class);
    
    // Categories routes  
    Route::resource('categories', CategoryController::class);
    
    // Stock Movements routes
    Route::resource('stock-movements', StockMovementController::class);
    
    // Reports routes
    Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/stock', [ReportController::class, 'stockReport'])->name('stock');
    Route::get('/movements', [ReportController::class, 'movementReport'])->name('movements');
    Route::get('/low-stock', [ReportController::class, 'lowStockReport'])->name('low-stock');
    Route::get('/export/stock', [ReportController::class, 'exportStock'])->name('export.stock');
    Route::get('/export/movements', [ReportController::class, 'exportMovements'])->name('export.movements');
    Route::get('/export/low-stock', [ReportController::class, 'exportLowStock'])->name('export.low-stock');

});

    // Users routes (only for admin/super_admin)
    Route::middleware('can:manage-users')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::resource('users', \App\Http\Controllers\UserController::class)->middleware(['auth', 'admin']);
});



require __DIR__.'/auth.php';
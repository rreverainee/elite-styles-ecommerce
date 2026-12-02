<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index'])
    ->name('home');
        
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

Route::middleware(['auth', 'admin'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Product Management
    Route::resource('admin/products', ProductController::class)
        ->names('admin.products');

    // Inventory Management
    Route::get('/admin/inventory', [InventoryController::class, 'index'])
        ->name('admin.inventory.index');

    // AJAX Stock Update
    Route::patch('/admin/inventory/{variation}/stock', [InventoryController::class, 'updateStock'])
        ->name('admin.inventory.updateStock');

});

require __DIR__.'/auth.php';
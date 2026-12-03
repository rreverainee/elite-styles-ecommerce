<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Public Storefront Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [StorefrontController::class, 'index'])
    ->name('home');

Route::get('/shop', [StorefrontController::class, 'shop'])
    ->name('shop.index');

Route::get('/shop/{slug}', [StorefrontController::class, 'show'])
    ->name('shop.show');


Route::get('/dashboard', function () {

    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');

})->middleware(['auth'])->name('dashboard');
/*
|--------------------------------------------------------------------------
| Profile Management
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
        Route::patch('/profile/address', [
    ProfileController::class,
    'updateAddress'
])->name('profile.address.update');

Route::delete('/profile/address', [
    ProfileController::class,
    'destroyAddress'
])->name('profile.address.destroy');

   // Route::delete('/profile', [ProfileController::class, 'destroy'])
    //    ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

// Admin Dashboard
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

    // Product Management
    Route::resource('admin/products', ProductController::class)
        ->names('admin.products');


    // Inventory Management
    Route::get('/admin/inventory', [InventoryController::class, 'index'])
        ->name('admin.inventory.index');

    Route::patch('/admin/inventory/{variation}/stock', [InventoryController::class, 'updateStock'])
        ->name('admin.inventory.updateStock');


    // Order Management
    Route::get('/admin/orders', [OrderController::class, 'index'])
        ->name('admin.orders.index');

    Route::get('/admin/orders/{order}', [OrderController::class, 'show'])
        ->whereNumber('order')
        ->name('admin.orders.show');

    Route::patch('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->whereNumber('order')
        ->name('admin.orders.updateStatus');
// Customer Management
Route::get('/admin/customers', [CustomerController::class, 'index'])
    ->name('admin.customers.index');

Route::get('/admin/customers/{id}', [CustomerController::class, 'show'])
    ->whereNumber('id')
    ->name('admin.customers.show');

// Sales Reports
Route::get('/admin/sales', [SalesReportController::class, 'index'])
    ->name('admin.sales.index');

Route::get('/admin/sales/export', [SalesReportController::class, 'export'])
    ->name('admin.sales.export');
    });


/*
|--------------------------------------------------------------------------
| Shopping Cart Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add', [CartController::class, 'store'])
        ->name('cart.store');

    Route::get('/cart/count', [CartController::class, 'count'])
        ->name('cart.count');

    Route::patch('/cart/{id}', [CartController::class, 'update'])
        ->whereNumber('id')
        ->name('cart.update');

    Route::delete('/cart/{id}', [CartController::class, 'destroy'])
        ->whereNumber('id')
        ->name('cart.destroy');

});


/*
|--------------------------------------------------------------------------
| Checkout Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])
        ->name('checkout.success');

});


/*
|--------------------------------------------------------------------------
| Customer Order History
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/my-orders', [CustomerOrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/my-orders/{orderNumber}', [CustomerOrderController::class, 'show'])
        ->name('orders.show');

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
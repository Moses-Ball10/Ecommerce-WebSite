<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrederController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserOrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use function Termwind\render;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;


Route::get('/', function () {
    return view('home');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/orders', [OrederController::class, 'index'])->name('order.index');
    Route::get('/myorders', [UserOrderController::class, 'index'])->name('myorder.index');
    Route::post('/myorders', [OrederController::class, 'store'])->name('myorder.store');
    Route::post('/myorders', [UserOrderController::class, 'store'])->name('myorder.store');
    Route::post('/myorders/{order}/cancel', [UserOrderController::class, 'cancel'])->name('user.orders.cancel');
    Route::delete('/orders/{order}', [OrederController::class, 'destroy'])->name('order.destroy');
    Route::patch('/orders/{order}/status', [OrederController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    // Route::get('/admin_home_page', function () {
    // return view('admin_home_page');})->name('admin_home_page');
    Route::get('/admin_home_page', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin_home_page'); 
    Route::delete('/users/{id}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('user.destroy');
    Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');
    Route::get('/orders/export', function () {
        return Excel::download(new OrdersExport, 'orders.xlsx');
    })->name('orders.export');

});

require __DIR__.'/auth.php';

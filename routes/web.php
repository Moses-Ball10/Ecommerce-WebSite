<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrederController;
use Illuminate\Support\Facades\Route;

use function Termwind\render;

Route::get('/', function () {
    return view('home');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', function () {
    return view('dashboard');})->name('dashboard');
    Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
    Route::delete('/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/orders', [\App\Http\Controllers\OrederController::class, 'index'])->name('order.index');
    Route::post('/orders', [\App\Http\Controllers\OrederController::class, 'store'])->name('order.store');
    Route::delete('/orders/{order}', [\App\Http\Controllers\OrederController::class, 'destroy'])->name('order.destroy');
    Route::patch('/orders/{order}/status', [OrederController::class, 'updateStatus'])->name('orders.updateStatus');

    // Route::get('/admin_home_page', function () {
    // return view('admin_home_page');})->name('admin_home_page');
    Route::get('/admin_home_page', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin_home_page'); 
    Route::delete('/users/{id}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('user.destroy');
});

require __DIR__.'/auth.php';

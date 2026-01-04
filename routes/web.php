<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\DashboardController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/product/{id}', [HomeController::class, 'show'])->name('product.show');

Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [App\Http\Controllers\CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');

Route::post('/checkout', [App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/history', [App\Http\Controllers\CheckoutController::class, 'history'])->name('transactions.history');

Route::middleware(['auth', 'is_admin'])->group(function () {

Route::get('/admin/transactions/print', [App\Http\Controllers\AdminTransactionController::class, 'print'])->name('admin.transactions.print');

Route::get('/admin/transactions', [App\Http\Controllers\AdminTransactionController::class, 'index'])->name('admin.transactions.index');
Route::get('/admin/transactions/{id}', [App\Http\Controllers\AdminTransactionController::class, 'show'])->name('admin.transactions.show');
    
Route::get('/admin', [App\Http\Controllers\DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
    
Route::get('/admin/products/create', [App\Http\Controllers\ProductController::class, 'create'])->name('products.create');
Route::post('/admin/products', [App\Http\Controllers\ProductController::class, 'store'])->name('products.store');

Route::get('/admin/products/{id}/edit', [App\Http\Controllers\ProductController::class, 'edit'])->name('products.edit');
Route::put('/admin/products/{id}', [App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
Route::delete('/admin/products/{id}', [App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');
});
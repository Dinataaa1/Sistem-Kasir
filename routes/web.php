<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected (harus login)
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Khusus Admin: Kategori & Restok Barang
    Route::middleware(['admin'])->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::get('/products/restock', [ProductController::class, 'restockForm'])->name('products.restock');
        Route::post('/products/restock', [ProductController::class, 'restockStore'])->name('products.restock.store');
    });

    Route::resource('products', ProductController::class);
    Route::resource('customers', CustomerController::class);

    Route::get('/transactions/report', [TransactionController::class, 'report'])->name('transactions.report');
    Route::patch('/transactions/{id}/batal', [TransactionController::class, 'batal'])->name('transactions.batal');
    Route::resource('transactions', TransactionController::class)->except(['edit', 'update']);
});

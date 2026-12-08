<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    // Breeze redirects here after login; send each role to its home screen
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->isAdmin() ? 'products.index' : 'transactions.create');
    })->name('dashboard');

    // profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // admin + cashier
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'show']);

    // admin only
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::delete('transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('products', ProductController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
    });
});

require __DIR__ . '/auth.php';

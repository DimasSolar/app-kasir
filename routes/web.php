<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/transactions/create');

Route::resource('products', ProductController::class)->except('show');
Route::resource('transactions', TransactionController::class)->except(['edit', 'update']);

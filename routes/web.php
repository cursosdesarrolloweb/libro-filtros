<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\Panel;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/panel/products', [Panel\ProductController::class, 'index'])->name('panel.products.index');

<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ClientsController;

Route::get('suppliers/report', [SuppliersController::class, 'report'])->name('suppliers.report');
Route::get('products/report', [ProductsController::class, 'report'])->name('products.report');
Route::resource('suppliers', SuppliersController::class);
Route::resource('products', ProductsController::class);
Route::get('/', [IndexController::class, 'index'])->name('admin.dashboard');
Route::resource('clients', ClientsController::class);

<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SuppliersController;
use App\Http\Controllers\IndexController;


Route::resource('suppliers', SuppliersController::class);
Route::resource('products', ProductsController::class);
Route::get('/', [IndexController::class, 'index'])->name('admin.dashboard');
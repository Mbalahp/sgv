<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\IndexController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('suppliers/report', [SupplierController::class, 'report'])->name('suppliers.report');
Route::get('products/report', [ProductController::class, 'report'])->name('products.report');
Route::resource('suppliers', SupplierController::class);
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);
Route::resource('subcategories', SubcategoryController::class);
Route::get('/', [IndexController::class, 'index'])->name('admin.dashboard');
Route::resource('clients', ClientController::class);

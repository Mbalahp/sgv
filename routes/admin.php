<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\IndexController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

// Relatórios específicos devem ser registrados antes dos recursos para não serem confundidos com IDs.
Route::get('suppliers/report', [SupplierController::class, 'report'])->name('suppliers.report');
Route::get('products/report', [ProductController::class, 'report'])->name('products.report');
Route::get('categories/report', [CategoryController::class, 'report'])->name('categories.report');
Route::get('subcategories/report', [SubcategoryController::class, 'report'])->name('subcategories.report');
Route::get('clients/report', [ClientController::class, 'report'])->name('clients.report');

// Recursos CRUD dos módulos administrativos.
Route::resource('suppliers', SupplierController::class);
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);
Route::resource('subcategories', SubcategoryController::class);
Route::get('/', [IndexController::class, 'index'])->name('admin.dashboard');
Route::resource('clients', ClientController::class);
Route::resource('sales', SaleController::class);
Route::resource('payments', PaymentController::class);

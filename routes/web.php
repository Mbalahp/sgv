<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\site\HomeController;
use App\Http\Controllers\Admin\SupplierController;

// Páginas públicas.
Route::get('/home', [HomeController::class, 'home'])->name('home');
Route::get('/check', [HomeController::class, 'check'])->name('check');
Route::get('/register', [HomeController::class, 'register'])->name('register');

// Pedido de fornecedor, ficha de registo e consulta.
Route::post('/pedidoFornecedor', [SupplierController::class, 'storeRequest'])
    ->middleware('throttle:5,1');
Route::get('/ficha/{code}', [SupplierController::class, 'sheet'])
    ->middleware('throttle:20,1')
    ->name('supplier.sheet');
Route::post('/estadoPedido', [SupplierController::class, 'checkStatus'])
    ->middleware('throttle:10,1')
    ->name('estadoPedido');

// Aprovação e rejeição (admin).
Route::patch('suppliers/{supplier}/aprovar', [SupplierController::class, 'approve'])->name('suppliers.approve');
Route::patch('suppliers/{supplier}/rejeitar', [SupplierController::class, 'reject'])->name('suppliers.reject');
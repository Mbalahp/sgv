<?php

use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\InitialAdministratorController;
use App\Http\Controllers\site\HomeController;
use App\Http\Controllers\site\OrderController;
use Illuminate\Support\Facades\Route;

// Páginas públicas.
Route::get('/setup', [InitialAdministratorController::class, 'create'])->name('setup.admin');
Route::post('/setup', [InitialAdministratorController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('setup.admin.store');
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/home', [HomeController::class, 'home'])->name('site.home');
Route::get('/show/{product}', [HomeController::class, 'show'])->name('site.show');
Route::get('/carrinho', [OrderController::class, 'cart'])->name('cart.index');
Route::post('/carrinho/{product}', [OrderController::class, 'add'])->name('cart.add');
Route::patch('/carrinho/{product}', [OrderController::class, 'update'])->name('cart.update');
Route::delete('/carrinho/{product}', [OrderController::class, 'remove'])->name('cart.remove');
Route::post('/encomendas', [OrderController::class, 'place'])->name('orders.place')->middleware('throttle:5,1');
Route::get('/encomendas/{reference}', [OrderController::class, 'confirmation'])
    ->where('reference', 'ENC-[A-Z0-9]+')
    ->name('orders.confirmation');
Route::get('/check', [HomeController::class, 'check'])->name('check');
Route::get('/registerForn', [HomeController::class, 'registerForn'])->name('registerForn');

// Pedido de fornecedor, ficha de registo e consulta.
Route::post('/pedidoFornecedor', [SupplierController::class, 'storeRequest'])
    ->middleware('throttle:5,1')
    ->name('supplier.request');
Route::get('/ficha/{code}', [SupplierController::class, 'sheet'])
    ->middleware('throttle:20,1')
    ->name('supplier.sheet');
Route::post('/estadoPedido', [SupplierController::class, 'checkStatus'])
    ->middleware('throttle:10,1')
    ->name('estadoPedido');

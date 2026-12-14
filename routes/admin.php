<?php

// Rotas administrativas do sistema.

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\IndexController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

// Rota para gerar o PDF individual do produto.
Route::get('/user/products/details/{product}/pdf', [ProductController::class, 'downloadPdf'])
    ->name('products.singlepdf');
// Relatórios específicos devem ser registrados antes dos recursos para não serem confundidos com IDs.
// Rota para gerar o relatório PDF de fornecedores.
Route::get('suppliers/report', [SupplierController::class, 'report'])->name('suppliers.report');
// Rota para gerar o relatório PDF de produtos.
Route::get('products/report', [ProductController::class, 'report'])->name('products.report');
// Rota para gerar o relatório PDF de categorias.
Route::get('categories/report', [CategoryController::class, 'report'])->name('categories.report');
// Rota para gerar o relatório PDF de subcategorias.
Route::get('subcategories/report', [SubcategoryController::class, 'report'])->name('subcategories.report');
// Rota para gerar o relatório PDF de clientes.
Route::get('clients/report', [ClientController::class, 'report'])->name('clients.report');
// Rota para gerar o relatório PDF de vendas.
Route::get('sales/report', [SaleController::class, 'report'])->name('sales.report');

// Recursos CRUD dos módulos administrativos.
// Rotas CRUD de fornecedores.
Route::resource('suppliers', SupplierController::class);
// Rotas CRUD de produtos.
Route::resource('products', ProductController::class);
// Rotas CRUD de categorias.
Route::resource('categories', CategoryController::class);
// Rotas CRUD de subcategorias.
Route::resource('subcategories', SubcategoryController::class);
// Rota do dashboard administrativo.
Route::get('/', [IndexController::class, 'index'])->name('admin.dashboard');
// Rota que fornece os dados atualizados do gráfico de compras e vendas.
Route::get('dashboard/chart-data', [IndexController::class, 'chartData'])->name('admin.dashboard.chart-data');
// Rotas CRUD de clientes.
Route::resource('clients', ClientController::class);
// Rotas CRUD de vendas.
Route::resource('sales', SaleController::class);
//Rota para Pesquisa dos clientes dentro do input.
Route::get('/clients/buscar-codigo', [ClientController::class, 'findByCode'])
    ->name('clients.findByCode');

<?php

// Rotas administrativas do sistema.

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\IndexController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

// Todas as rotas administrativas exigem sessão e autorização por perfil.
Route::prefix('admin')->middleware(['auth', 'permission'])->group(function () {
    // Rota do dashboard administrativo.
    Route::get('/', [IndexController::class, 'index'])->name('admin.dashboard');
    // Rota que fornece os dados atualizados do gráfico de compras e vendas.
    Route::get('dashboard/chart-data', [IndexController::class, 'chartData'])->name('admin.dashboard.chart-data');

    // Rota para gerar o PDF individual do produto.
    Route::get('user/products/details/{product}/pdf', [ProductController::class, 'downloadPdf'])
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
    // Aprovação e rejeição são ações de atualização do recurso fornecedor.
    Route::patch('suppliers/{supplier}/aprovar', [SupplierController::class, 'approve'])->name('suppliers.approve');
    Route::patch('suppliers/{supplier}/rejeitar', [SupplierController::class, 'reject'])->name('suppliers.reject');
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}', [OrderController::class, 'update'])->name('orders.update');

    // Rota para pesquisa dos clientes dentro do input (antes do resource de clientes).
    Route::get('clients/buscar-codigo', [ClientController::class, 'findByCode'])
        ->name('clients.findByCode');

    // Recursos CRUD mantêm os nomes convencionais usados pelo middleware para mapear permissões.
    Route::resource('suppliers', SupplierController::class);
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('subcategories', SubcategoryController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('employees', EmployeeController::class)->except(['show']);
    Route::resource('roles', RoleController::class)->except(['show']);
    // O histórico é somente de leitura; não há endpoints para alterar entradas de auditoria.
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs.index');
    Route::resource('sales', SaleController::class);
});

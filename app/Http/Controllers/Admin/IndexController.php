<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index()
    {
        // Total de fornecedores registados
        $suppliersCount = Supplier::count();
        $suppliers = Supplier::latest()->get();

        // Totais de produtos
        $productsCount = Product::count();
        $totalQuantity = Product::sum('quantity');

        // Valor total em stock
        $stockValue = Product::sum(DB::raw('purchasePrice * quantity'));

        // Produtos com stock baixo
        $lowStockThreshold = 5;
        $lowStockProducts = Product::where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity', 'asc')
            ->get();
        $lowStockCount = $lowStockProducts->count();

        // Produtos próximos da validade
        $expiringSoonProducts = Product::whereNotNull('expirationDate')
            ->whereBetween('expirationDate', [now()->startOfDay(), now()->addDays(30)->endOfDay()])
            ->orderBy('expirationDate', 'asc')
            ->get();
        $expiringSoonCount = $expiringSoonProducts->count();

        // Lista recente de produtos
        $products = Product::latest()->get();

        return view('admin.dashboard.dashboard.index', compact(
            'suppliersCount',
            'suppliers',
            'productsCount',
            'totalQuantity',
            'stockValue',
            'lowStockProducts',
            'lowStockCount',
            'expiringSoonProducts',
            'expiringSoonCount',
            'products'
        ));
    }
}

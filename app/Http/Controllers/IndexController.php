<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Suppliers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public function index()
    {
        // Total de fornecedores registados
        $suppliersCount = Suppliers::count();
        $suppliers = Suppliers::latest()->get();

        // Totais de produtos
        $productsCount = Products::count();
        $totalQuantity = Products::sum('quantity');

        // Valor total em stock 
        $stockValue = Products::sum(DB::raw('purchasePrice * quantity'));

        // Produtos com stock baixo 
        $lowStockThreshold = 5;
        $lowStockProducts = Products::where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity', 'asc')
            ->get();
        $lowStockCount = $lowStockProducts->count();

        // Produtos próximos da validade 
        $expiringSoonProducts = Products::whereNotNull('expirationDate')
            ->whereBetween('expirationDate', [now()->startOfDay(), now()->addDays(30)->endOfDay()])
            ->orderBy('expirationDate', 'asc')
            ->get();
        $expiringSoonCount = $expiringSoonProducts->count();

        // Lista recente de produtos 
        $products = Products::latest()->get();

        return view('admin.dashboard.index.index', compact(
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
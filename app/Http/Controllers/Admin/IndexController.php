<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class IndexController extends Controller
{
    // Limites usados para identificar stock baixo e produtos a vencer.
    private const LOW_STOCK_THRESHOLD = 5;

    private const EXPIRING_SOON_DAYS = 30;

    public function index(): View
    {
        // Totais apresentados no dashboard.
        $clientsCount = Client::count();
        $suppliersCount = Supplier::count();
        $suppliers = Supplier::latest()->get();
        $productsCount = Product::count();
        $totalQuantity = Product::sum('quantity');

        // Valor do stock: preço de compra multiplicado pela quantidade.
        $stockValue = Product::sum(DB::raw('purchasePrice * quantity'));

        // Produtos com stock baixo, mas que ainda têm unidades.
        $lowStockProducts = Product::where('quantity', '>', 0)
            ->where('quantity', '<=', self::LOW_STOCK_THRESHOLD)
            ->orderBy('quantity')
            ->get();
        $lowStockCount = $lowStockProducts->count();

        // Produtos cuja validade termina num intervalo  próximos 30 dias.
        $expiringSoonProducts = Product::whereNotNull('expirationDate')
            ->whereBetween('expirationDate', [
                now()->startOfDay(),
                now()->addDays(self::EXPIRING_SOON_DAYS)->endOfDay(),
            ])
            ->orderBy('expirationDate')
            ->get();
        $expiringSoonCount = $expiringSoonProducts->count();
        $products = Product::latest()->get();

        // Envia os valores para a página do dashboard.
        return view('admin.dashboard.dashboard.index', [
            'clientsCount' => $clientsCount,
            'suppliersCount' => $suppliersCount,
            'suppliers' => $suppliers,
            'productsCount' => $productsCount,
            'totalQuantity' => $totalQuantity,
            'stockValue' => $stockValue,
            'lowStockProducts' => $lowStockProducts,
            'lowStockCount' => $lowStockCount,
            'expiringSoonProducts' => $expiringSoonProducts,
            'expiringSoonCount' => $expiringSoonCount,
            'products' => $products,
        ]);
    }

    public function inventory(Request $request): View
    {
        // Lê os filtros da URL e verifica se os valores são válidos.
        $filters = $request->validate([
            'status' => ['nullable', 'in:all,expired,expiring,low_stock,out_of_stock,available'],
            'search' => ['nullable', 'string', 'max:100'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'categories_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $today = now()->toDateString();
        $expirationLimit = now()->addDays(self::EXPIRING_SOON_DAYS)->toDateString();
        $status = $filters['status'] ?? 'all';

        // Começa com todos os produtos e carrega as categorias e fornecedores.
        $productsQuery = Product::with(['category', 'supplier']);

        // Filtra pela validade ou pela quantidade em stock.
        if ($status === 'expired') {
            $productsQuery->whereDate('expirationDate', '<', $today);
        } elseif ($status === 'expiring') {
            $productsQuery->whereBetween('expirationDate', [$today, $expirationLimit]);
        } elseif ($status === 'low_stock') {
            $productsQuery->whereBetween('quantity', [1, self::LOW_STOCK_THRESHOLD]);
        } elseif ($status === 'out_of_stock') {
            $productsQuery->where('quantity', '<=', 0);
        } elseif ($status === 'available') {
            $productsQuery->where('quantity', '>', self::LOW_STOCK_THRESHOLD);
        }

        $search = $filters['search'] ?? '';
        if ($search !== '') {
            // Procura o texto no produto, fornecedor, tipo de produto e categoria.
            // O grupo mantém estas opções de pesquisa juntas.
            $productsQuery->where(function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('supplier', function (Builder $supplierQuery) use ($search): void {
                        $supplierQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('productType', 'like', "%{$search}%");
                    })
                    ->orWhereHas('category', function (Builder $categoryQuery) use ($search): void {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (! empty($filters['supplier_id'])) {
            $productsQuery->where('supplier_id', $filters['supplier_id']);
        }

        if (! empty($filters['categories_id'])) {
            $productsQuery->where('categories_id', $filters['categories_id']);
        }

        // Ordena os resultados, mostra 15 por página e mantém os filtros ao avançar.
        $products = $productsQuery
            ->orderBy('expirationDate')
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        // Envia os produtos, filtros e opções dos menus para a página.
        return view('admin.products.list.index', [
            'products' => $products,
            'suppliers' => Supplier::orderBy('name')->get(['id', 'name']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'filters' => [
                'status' => $status,
                'search' => $search,
                'supplier_id' => $filters['supplier_id'] ?? '',
                'categories_id' => $filters['categories_id'] ?? '',
            ],
            'statusOptions' => [
                'all' => 'Todos os produtos',
                'expired' => 'Vencidos',
                'expiring' => 'A vencer nos próximos '.self::EXPIRING_SOON_DAYS.' dias',
                'low_stock' => 'Stock baixo (1 a '.self::LOW_STOCK_THRESHOLD.')',
                'out_of_stock' => 'Sem stock',
                'available' => 'Stock normal',
            ],
            'today' => $today,
            'expirationLimit' => $expirationLimit,
            'lowStockThreshold' => self::LOW_STOCK_THRESHOLD,
        ]);
    }
}

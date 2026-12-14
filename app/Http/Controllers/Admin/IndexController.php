<?php

// Controller responsável pelos dados e indicadores do dashboard administrativo.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class IndexController extends Controller
{
    // Limites usados para identificar stock baixo e produtos a vencer.
    private const LOW_STOCK_THRESHOLD = 5;

    private const EXPIRING_SOON_DAYS = 30;

    // Lista os registros e envia os dados para a view.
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

        $salesTotal = (float) Sale::sum('total');
        $salesCost = (float) SaleItem::query()
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->sum(DB::raw('sale_items.quantity * products.purchasePrice'));
        $profit = $salesTotal - $salesCost;

        $currentMonthStart = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        $previousMonthStart = now()->subMonth()->startOfMonth();
        $previousMonthEnd = now()->subMonth()->endOfMonth();
        $currentMonthSales = (float) Sale::whereBetween('saleDate', [
            $currentMonthStart,
            $currentMonthEnd,
        ])
            ->sum('total');
        $previousMonthSales = (float) Sale::whereBetween('saleDate', [
            $previousMonthStart,
            $previousMonthEnd,
        ])
            ->sum('total');
        $currentMonthProfit = $this->profitForPeriod($currentMonthStart, $currentMonthEnd);
        $previousMonthProfit = $this->profitForPeriod($previousMonthStart, $previousMonthEnd);

        $salesChange = $this->percentageChange($currentMonthSales, $previousMonthSales);
        $profitChange = $this->percentageChange($currentMonthProfit, $previousMonthProfit);

        $chartData = $this->salesAndPurchasesForPeriod('month');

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
            'salesTotal' => $salesTotal,
            'profit' => $profit,
            'salesChange' => $salesChange,
            'profitChange' => $profitChange,
            'chartLabels' => $chartData['labels'],
            'salesChartData' => $chartData['sales'],
            'purchaseChartData' => $chartData['purchases'],
        ]);
    }

    // Devolve os valores atuais para atualizar o gráfico sem recarregar a página.
    public function chartData(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'period' => ['nullable', 'in:day,week,month,year'],
        ]);

        return response()->json(
            $this->salesAndPurchasesForPeriod($filters['period'] ?? 'month')
        );
    }

    /**
     * Agrupa vendas e compras pelos últimos nove intervalos selecionados no gráfico.
     *
     * @param  'day'|'week'|'month'|'year'  $period
     * @return array{labels: array<int, string>, sales: array<int, float>, purchases: array<int, float>}
     */
    private function salesAndPurchasesForPeriod(string $period): array
    {
        $now = now();
        $monthNames = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        $buckets = [];

        for ($offset = 8; $offset >= 0; $offset--) {
            if ($period === 'day') {
                $start = $now->copy()->startOfDay()->subDays($offset);
                $end = $start->copy()->endOfDay();
                $label = $start->format('d/m');
            } elseif ($period === 'week') {
                $start = $now->copy()->startOfWeek()->subWeeks($offset);
                $end = $start->copy()->endOfWeek();
                $label = $start->format('d/m').' - '.$end->format('d/m');
            } elseif ($period === 'month') {
                $start = $now->copy()->startOfMonth()->subMonths($offset);
                $end = $start->copy()->endOfMonth();
                $label = $monthNames[$start->month - 1].' '.$start->format('Y');
            } else {
                $start = $now->copy()->startOfYear()->subYears($offset);
                $end = $start->copy()->endOfYear();
                $label = $start->format('Y');
            }

            $buckets[] = [
                'start' => $start,
                'key' => $this->chartPeriodKey($start, $period),
                'label' => $label,
            ];
        }

        $chartStart = $buckets[0]['start'];
        $chartEnd = $now->copy()->endOfDay();
        $salesByPeriod = Sale::query()
            ->whereBetween('saleDate', [$chartStart, $chartEnd])
            ->get(['saleDate', 'total'])
            ->groupBy(fn (Sale $sale): string => $this->chartPeriodKey($sale->saleDate, $period))
            ->map(fn ($items): float => (float) $items->sum('total'));
        // Sem registos de entradas, as compras refletem produtos criados e o respetivo stock atual.
        $purchasesByPeriod = Product::query()
            ->whereBetween('created_at', [$chartStart, $chartEnd])
            ->get(['created_at', 'purchasePrice', 'quantity'])
            ->groupBy(fn (Product $product): string => $this->chartPeriodKey($product->created_at, $period))
            ->map(fn ($items): float => (float) $items->sum(
                fn (Product $product): float => (float) $product->purchasePrice * (int) $product->quantity
            ));

        $labels = [];
        $salesData = [];
        $purchaseData = [];

        foreach ($buckets as $bucket) {
            $labels[] = $bucket['label'];
            $salesData[] = (float) ($salesByPeriod[$bucket['key']] ?? 0);
            $purchaseData[] = (float) ($purchasesByPeriod[$bucket['key']] ?? 0);
        }

        return [
            'labels' => $labels,
            'sales' => $salesData,
            'purchases' => $purchaseData,
        ];
    }

    /**
     * Gera uma chave consistente para agrupar registros dentro do intervalo selecionado.
     *
     * @param  'day'|'week'|'month'|'year'  $period
     */
    private function chartPeriodKey(CarbonInterface $date, string $period): string
    {
        return match ($period) {
            'day' => $date->format('Y-m-d'),
            'week' => $date->format('o-W'),
            'month' => $date->format('Y-m'),
            'year' => $date->format('Y'),
        };
    }

    // Calcula o balanço de um período.
    private function profitForPeriod(CarbonInterface $start, CarbonInterface $end): float
    {
        return (float) SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.saleDate', [$start, $end])
            ->sum(DB::raw('sale_items.lineTotal - sale_items.quantity * products.purchasePrice'));
    }

    // Calcula a variação percentual entre dois valores.
    private function percentageChange(float $current, float $previous): float
    {
        if ($previous === 0.0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return (($current - $previous) / $previous) * 100;
    }

    // Calcula os dados e filtros do inventário.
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

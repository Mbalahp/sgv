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

/**
 * Reúne os indicadores do painel, os dados dos gráficos e a consulta de inventário.
 * Os cálculos partilhados ficam em métodos privados para manter a mesma regra
 * tanto na página inicial como nos pedidos assíncronos do gráfico.
 */
class IndexController extends Controller
{
    // Quantidade máxima (inclusive) para um produto ser considerado "stock baixo".
    private const LOW_STOCK_THRESHOLD = 5;

    // Número de dias à frente em que um produto é considerado "a vencer".
    private const EXPIRING_SOON_DAYS = 30;

    /**
     * Página principal do dashboard.
     *
     * Calcula todos os indicadores (totais, stock, vendas, lucro, variações
     * mensais e dados do gráfico) e envia-os para a view.
     */
    public function index(): View
    {
        // ===== Totais gerais (cartões do topo) =====
        // count() faz SELECT COUNT(*); soft deletes são ignorados automaticamente
        // nos models que usam SoftDeletes.
        $clientsCount = Client::count();
        $suppliersCount = Supplier::count();
        $suppliers = Supplier::latest()->get();
        $productsCount = Product::count();

        // Calcula o ticket médio diretamente para o mês e ano atuais
        $averageTicket = Sale::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->avg('total') ?? 0;

        // Soma das unidades em stock de todos os produtos.
        $totalQuantity = Product::sum('quantity');

        // ===== Valor do stock =====
        // Preço de compra x quantidade, somado em todos os produtos.
        // DB::raw permite usar uma expressão SQL dentro do sum().
        $stockValue = Product::sum(DB::raw('purchasePrice * quantity'));

        // ===== Stock baixo =====
        // Produtos com pelo menos 1 unidade e no máximo o limite definido.
        // (Os que têm 0 unidades são "sem stock", não "stock baixo".)
        // Ordena do que tem menos unidades para o que tem mais.
        $lowStockProducts = Product::where('quantity', '>', 0)
            ->where('quantity', '<=', self::LOW_STOCK_THRESHOLD)
            ->orderBy('quantity')
            ->get();
        $lowStockCount = $lowStockProducts->count();

        // ===== Produtos a vencer =====
        // Têm data de validade entre o início de hoje e o fim do 30.º dia seguinte.
        // startOfDay/endOfDay garantem que o dia de hoje e o último dia entram no intervalo.
        $expiringSoonProducts = Product::whereNotNull('expirationDate')
            ->whereBetween('expirationDate', [
                now()->startOfDay(),
                now()->addDays(self::EXPIRING_SOON_DAYS)->endOfDay(),
            ])
            ->orderBy('expirationDate')
            ->get();
        $expiringSoonCount = $expiringSoonProducts->count();

        // Todos os produtos, do mais recente para o mais antigo.
        $products = Product::latest()->get();

        // ===== Vendas e lucro totais =====
        // Total vendido (soma do total de todas as vendas).
        $salesTotal = (float) Sale::sum('total');

        // Custo das mercadorias vendidas: para cada linha vendida,
        // quantidade x preço de compra atual do produto.
        // Nota: usa o preço de compra de HOJE, por isso, se o preço de compra
        // mudar, o lucro das vendas antigas também muda.
        $salesCost = (float) SaleItem::query()
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->sum(DB::raw('sale_items.quantity * products.purchasePrice'));

        // Lucro = o que vendeu - o que custou.
        $profit = $salesTotal - $salesCost;

        // ===== Comparação mês atual vs mês anterior =====
        // Limites de cada mês (início às 00:00:00 e fim às 23:59:59).
        $currentMonthStart = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        $previousMonthStart = now()->subMonth()->startOfMonth();
        $previousMonthEnd = now()->subMonth()->endOfMonth();

        // Vendas de cada mês.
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

        // Lucro de cada mês (método privado mais abaixo).
        $currentMonthProfit = $this->profitForPeriod($currentMonthStart, $currentMonthEnd);
        $previousMonthProfit = $this->profitForPeriod($previousMonthStart, $previousMonthEnd);

        // Variação em percentagem (positiva = subiu, negativa = desceu).
        $salesChange = $this->percentageChange($currentMonthSales, $previousMonthSales);
        $profitChange = $this->percentageChange($currentMonthProfit, $previousMonthProfit);

        // ===== Dados iniciais do gráfico =====
        // Por defeito mostra os últimos 9 meses.
        $chartData = $this->salesAndPurchasesForPeriod('month');

        // Envia tudo para a página do dashboard.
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
            'averageTicket' => $averageTicket,
            'salesTotal' => $salesTotal,
            'profit' => $profit,
            'salesChange' => $salesChange,
            'profitChange' => $profitChange,
            'chartLabels' => $chartData['labels'],
            'salesChartData' => $chartData['sales'],
            'purchaseChartData' => $chartData['purchases'],
        ]);
    }

    /**
     * Devolve os dados do gráfico em JSON.
     *
     * É chamado por JavaScript quando o utilizador muda o período do gráfico
     * (dia, semana, mês, ano), para atualizar sem recarregar a página.
     */
    public function chartData(Request $request): JsonResponse
    {
        // Só aceita um dos quatro períodos; se não vier nenhum, usa 'month'.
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
     * Funcionamento em 3 passos:
     *  1) Cria 9 "baldes" (intervalos) com início, chave e etiqueta.
     *  2) Vai buscar as vendas e as compras de todo o período e agrupa-as pela chave.
     *  3) Para cada balde, escolhe o total correspondente (ou 0 se não houver).
     *
     * @param  'day'|'week'|'month'|'year'  $period
     * @return array{labels: array<int, string>, sales: array<int, float>, purchases: array<int, float>}
     */
    private function salesAndPurchasesForPeriod(string $period): array
    {
        $now = now();
        $monthNames = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        $buckets = [];

        // ===== Passo 1: criar os 9 intervalos =====
        // offset 8 = o mais antigo; offset 0 = o atual (por isso o gráfico
        // fica por ordem cronológica, do mais antigo para o mais recente).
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

            // A chave é o que liga os registos ao balde (ver chartPeriodKey).
            $buckets[] = [
                'start' => $start,
                'key' => $this->chartPeriodKey($start, $period),
                'label' => $label,
            ];
        }

        // ===== Passo 2: buscar e agrupar os dados =====
        // Do início do balde mais antigo até ao fim de hoje.
        $chartStart = $buckets[0]['start'];
        $chartEnd = $now->copy()->endOfDay();

        // Vendas: agrupa por período e soma o total de cada grupo.
        $salesByPeriod = Sale::query()
            ->whereBetween('saleDate', [$chartStart, $chartEnd])
            ->get(['saleDate', 'total'])
            ->groupBy(fn (Sale $sale): string => $this->chartPeriodKey($sale->saleDate, $period))
            ->map(fn ($items): float => (float) $items->sum('total'));

        // Compras: não existe tabela de entradas de stock, por isso estima-se
        // pelos produtos criados no período (preço de compra x quantidade atual).
        // Isto é uma aproximação: se o stock já foi vendido, o valor mostrado
        // é menor do que o realmente comprado.
        $purchasesByPeriod = Product::query()
            ->whereBetween('created_at', [$chartStart, $chartEnd])
            ->get(['created_at', 'purchasePrice', 'quantity'])
            ->groupBy(fn (Product $product): string => $this->chartPeriodKey($product->created_at, $period))
            ->map(fn ($items): float => (float) $items->sum(
                fn (Product $product): float => (float) $product->purchasePrice * (int) $product->quantity
            ));

        // ===== Passo 3: montar as séries finais =====
        $labels = [];
        $salesData = [];
        $purchaseData = [];

        foreach ($buckets as $bucket) {
            $labels[] = $bucket['label'];
            // "?? 0": se não houve vendas/compras neste intervalo, mostra 0.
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
     * Gera uma chave consistente para agrupar registos dentro do intervalo selecionado.
     *
     * Duas datas do mesmo dia/semana/mês/ano dão a mesma chave, e é isso que
     * permite agrupá-las. Exemplos: '2026-12-21', '2026-52', '2026-12', '2026'.
     *
     * Na semana usa-se 'o-W' (ano ISO + número da semana) e não 'Y-W',
     * porque no fim de dezembro/início de janeiro o ano normal e o ano ISO
     * podem ser diferentes.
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

    /**
     * Calcula o lucro de um período.
     *
     * Para cada linha vendida: total da linha - (quantidade x preço de compra).
     * Soma tudo o que foi vendido entre as duas datas.
     * O join com "sales" serve para filtrar pela data da venda.
     */
    private function profitForPeriod(CarbonInterface $start, CarbonInterface $end): float
    {
        return (float) SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.saleDate', [$start, $end])
            ->sum(DB::raw('sale_items.lineTotal - sale_items.quantity * products.purchasePrice'));
    }

    /**
     * Calcula a variação percentual entre dois valores.
     *
     * Fórmula: (atual - anterior) / anterior x 100.
     * Se o anterior for 0 não se pode dividir: devolve 100% quando já há
     * valor atual (subiu a partir do zero) e 0% quando não há nada.
     */
    private function percentageChange(float $current, float $previous): float
    {
        if ($previous === 0.0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return (($current - $previous) / $previous) * 100;
    }

    /**
     * Página de inventário, com filtros.
     *
     * Filtros aceites pela URL:
     *  - status        → all, expired, expiring, low_stock, out_of_stock, available
     *  - search        → texto (produto, fornecedor, tipo de produto ou categoria)
     *  - supplier_id   → fornecedor
     *  - categories_id → categoria
     */
    public function inventory(Request $request): View
    {
        // validate() rejeita valores inválidos (por exemplo um status inventado
        // ou um fornecedor que não existe) e volta à página com erro.
        $filters = $request->validate([
            'status' => ['nullable', 'in:all,expired,expiring,low_stock,out_of_stock,available'],
            'search' => ['nullable', 'string', 'max:100'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'categories_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        // Datas de referência em texto (AAAA-MM-DD).
        $today = now()->toDateString();
        $expirationLimit = now()->addDays(self::EXPIRING_SOON_DAYS)->toDateString();
        $status = $filters['status'] ?? 'all';

        // Consulta base: todos os produtos, com categoria e fornecedor
        // já carregados (with evita uma consulta extra por linha).
        $productsQuery = Product::with(['category', 'supplier']);

        // ===== Filtro por estado (só um de cada vez) =====
        if ($status === 'expired') {
            // Já passou a validade.
            $productsQuery->whereDate('expirationDate', '<', $today);
        } elseif ($status === 'expiring') {
            // Vence entre hoje e daqui a 30 dias.
            $productsQuery->whereBetween('expirationDate', [$today, $expirationLimit]);
        } elseif ($status === 'low_stock') {
            // Entre 1 unidade e o limite de stock baixo.
            $productsQuery->whereBetween('quantity', [1, self::LOW_STOCK_THRESHOLD]);
        } elseif ($status === 'out_of_stock') {
            $productsQuery->where('quantity', '<=', 0);
        } elseif ($status === 'available') {
            // Acima do limite de stock baixo.
            $productsQuery->where('quantity', '>', self::LOW_STOCK_THRESHOLD);
        }

        // ===== Filtro de pesquisa =====
        $search = $filters['search'] ?? '';
        if ($search !== '') {
            // Procura o texto em 4 sítios: nome do produto, nome do fornecedor,
            // tipo de produto do fornecedor e nome da categoria.
            // O where com função agrupa estas opções entre parênteses, para o OR
            // não se misturar com os outros filtros.
            // orWhereHas = "ou existe uma relação que cumpra esta condição".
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

        // ===== Filtros por fornecedor e por categoria =====
        if (! empty($filters['supplier_id'])) {
            $productsQuery->where('supplier_id', $filters['supplier_id']);
        }

        if (! empty($filters['categories_id'])) {
            $productsQuery->where('categories_id', $filters['categories_id']);
        }

        // Ordena por validade (os que vencem primeiro aparecem primeiro),
        // depois por nome e por id (desempate). Pagina 15 por página e
        // withQueryString() mantém os filtros nos links da paginação.
        $products = $productsQuery
            ->orderBy('expirationDate')
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        // Envia os produtos, os filtros atuais e as opções dos menus para a view.
        return view('admin.products.list.index', [
            'products' => $products,
            'suppliers' => Supplier::orderBy('name')->get(['id', 'name']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            // Devolve os filtros já "limpos" para os campos do formulário
            // aparecerem preenchidos com o que o utilizador escolheu.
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

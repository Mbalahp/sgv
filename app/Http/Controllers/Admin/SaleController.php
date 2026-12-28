<?php

// Controller administrativo responsável pelas operações de vendas.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\ActivityLogger;
use Dompdf\Dompdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Gere vendas presenciais, as respectivas linhas e a movimentação de stock.
 */
class SaleController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger) {}

    /**
     * Lista vendas recentes com cliente e funcionário carregados em conjunto.
     *
     * A ordenação por data e ID torna a ordem estável; a paginação evita trazer
     * todo o histórico para uma única resposta.
     */
    public function index(): View
    {
        $sales = Sale::query()
            ->with(['client', 'employee'])
            ->latest('saleDate')
            ->latest('id')
            ->paginate(15);

        return view('admin.sales.list.index', compact('sales'));
    }

    /**
     * Gera o relatório PDF das vendas com os dados do cliente associados.
     * O HTML é convertido para uma página A4 horizontal e enviado como descarga.
     */
    public function report(): Response
    {
        $sales = Sale::query()->with(['client', 'employee'])->orderBy('id')->get();

        // O PDF é renderizado a partir de uma view dedicada, sem carregar o layout administrativo.
        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('admin.sales.report.index', ['sales' => $sales])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            // Corrigi o nome do ficheiro: estava "relatorio-produtos.pdf".
            'Content-Disposition' => 'attachment; filename="relatorio-vendas.pdf"',
        ]);
    }

    /**
     * Prepara o formulário de venda com clientes e produtos disponíveis.
     * A lista de produtos inclui códigos, preços e quantidades para a pesquisa,
     * leitura de código de barras e verificação de stock no formulário.
     */
    public function create(Request $request): View
    {
        // Uma conta só regista vendas depois de estar ligada a um funcionário com código.
        $this->authenticatedEmployee($request);

        $clients = Client::query()
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'nif']);

        return view('admin.sales.create.index', [
            'sale' => null,
            'clients' => $clients,
            'products' => Product::query()->orderBy('name')->get([
                'id', 'name', 'code', 'barcode', 'sellingPrice', 'quantity',
            ]),
        ]);
    }

    /**
     * Valida e grava uma venda presencial dentro de uma transacção.
     * As linhas, o total, o valor recebido e a redução do stock são confirmados
     * juntos; qualquer falha reverte todas estas alterações.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $employee = $this->authenticatedEmployee($request);
        $saleData = $this->validated($request);

        // Cabeçalho, linhas, stock e auditoria devem confirmar ou reverter juntos.
        $sale = DB::transaction(function () use ($employee, $saleData, $user): Sale {
            [$items, $total, $products] = $this->prepareItems($saleData['items']);
            [$amountPaid, $change] = $this->cashTender($total, $saleData['amount_paid']);

            $sale = Sale::create([
                'client_id' => $this->resolveClientId($saleData),
                // Atribuição vem da sessão autenticada, nunca de um employee_id do navegador.
                'employee_id' => $employee->id,
                // Guarda o código como snapshot para preservar o identificador histórico.
                'employee_code' => $employee->code,
                'saleDate' => $saleData['sale_date'] ?? now(),
                'total' => $total,
                'amountPaid' => $amountPaid,
                'changeAmount' => $change,
                'notes' => $saleData['notes'] ?? null,
            ]);

            $sale->items()->createMany($items);

            foreach ($items as $item) {
                $products->get($item['product_id'])->decrement('quantity', $item['quantity']);
            }

            $this->activityLogger->record(
                $user,
                'sales.created',
                "Venda #{$sale->id} registada pelo funcionário {$employee->code}.",
                $sale,
                ['employee_code' => $employee->code, 'total' => $total],
            );

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Venda registada com sucesso.');
    }

    /** Mostra a venda com cliente, linhas e dados actuais dos produtos relacionados. */
    public function show(Sale $sale): View
    {
        $sale->load(['client', 'employee', 'items.product']);

        return view('admin.sales.details.index', compact('sale'));
    }

    /**
     * Preenche o formulário de edição com a venda existente, os clientes
     * disponíveis e o catálogo actual usado para rever as linhas.
     */
    public function edit(Sale $sale): View
    {
        $sale->load(['client', 'items']);

        return view('admin.sales.edit.index', [
            'sale' => $sale,
            'clients' => Client::query()->orderBy('name')->get(['id', 'name', 'phone', 'nif']),
            'products' => Product::query()->orderBy('name')->get([
                'id', 'name', 'code', 'barcode', 'sellingPrice', 'quantity',
            ]),
        ]);
    }

    /**
     * Substitui os dados e as linhas de uma venda existente.
     * Primeiro repõe o stock reservado pela versão antiga; depois valida
     * e reserva os produtos da versão nova, tudo na mesma transacção.
     */
    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $saleData = $this->validated($request);

        DB::transaction(function () use ($saleData, $sale, $user): void {
            $lockedSale = Sale::query()->lockForUpdate()->with('items')->findOrFail($sale->id);

            foreach ($lockedSale->items as $oldItem) {
                if ($oldItem->product_id) {
                    Product::withTrashed()->whereKey($oldItem->product_id)->increment('quantity', $oldItem->quantity);
                }
            }

            [$items, $total, $products] = $this->prepareItems($saleData['items']);
            [$amountPaid, $change] = $this->cashTender($total, $saleData['amount_paid']);

            $lockedSale->update([
                'client_id' => $this->resolveClientId($saleData),
                // A edição não altera employee_id nem employee_code: a autoria original mantém-se.
                'saleDate' => $saleData['sale_date'] ?? $lockedSale->saleDate,
                'total' => $total,
                'amountPaid' => $amountPaid,
                'changeAmount' => $change,
                'notes' => $saleData['notes'] ?? null,
            ]);

            $lockedSale->items()->delete();
            $lockedSale->items()->createMany($items);

            foreach ($items as $item) {
                $products->get($item['product_id'])->decrement('quantity', $item['quantity']);
            }

            $this->activityLogger->record(
                $user,
                'sales.updated',
                "Venda #{$lockedSale->id} atualizada.",
                $lockedSale,
                ['employee_code' => $lockedSale->employee_code, 'total' => $lockedSale->total],
            );
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Venda atualizada com sucesso.');
    }

    /**
     * Remove uma venda de forma transaccional e repõe cada quantidade vendida.
     * O bloqueio da venda impede duas operações simultâneas de reporem o stock
     * mais de uma vez.
     */
    public function destroy(Request $request, Sale $sale): RedirectResponse
    {
        $user = $this->authenticatedUser($request);

        DB::transaction(function () use ($sale, $user): void {
            $lockedSale = Sale::query()->lockForUpdate()->with('items')->findOrFail($sale->id);

            // O stock é reposto antes da eliminação para não perder as quantidades das linhas.
            foreach ($lockedSale->items as $item) {
                if ($item->product_id) {
                    Product::withTrashed()->whereKey($item->product_id)->increment('quantity', $item->quantity);
                }
            }

            $this->activityLogger->record(
                $user,
                'sales.deleted',
                "Venda #{$lockedSale->id} removida.",
                $lockedSale,
                ['employee_code' => $lockedSale->employee_code, 'total' => $lockedSale->total],
            );

            $lockedSale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Venda removida com sucesso.');
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        // Evita confiar apenas no middleware quando este método é chamado diretamente.
        abort_unless($user instanceof User && $user->is_active, 403);

        return $user;
    }

    private function authenticatedEmployee(Request $request): Employee
    {
        $employee = $this->authenticatedUser($request)->employee;
        // Sem funcionário associado não existe código confiável para gravar na venda.
        abort_unless($employee, 403, 'A sua conta não está associada a um funcionário ativo.');

        return $employee;
    }

    /**
     * Filtra e valida os dados usados para criar ou actualizar uma venda.
     * Também adapta o formato antigo de produto único para a lista de linhas
     * e normaliza a escolha do cliente antes de validar as relações.
     */
    private function validated(Request $request): array
    {
        $data = $request->only([
            'client_type',
            'client_search',
            'client_id',
            'sale_date',
            'items',
            'amount_paid',
            'notes',
        ]);

        // Compatibilidade com o formato antigo do formulário, que enviava um produto único.
        if (! isset($data['items']) && $request->filled('product_id')) {
            $data['items'] = [[
                'product_id' => $request->input('product_id'),
                'quantity' => $request->input('quantity'),
            ]];
        }

        // Só os valores previstos são aceites para escolher o tipo de cliente.
        $data['client_type'] = in_array($data['client_type'] ?? null, ['final', 'registered'], true)
            ? $data['client_type']
            : 'final';

        $data['client_search'] = isset($data['client_search'])
            ? trim((string) $data['client_search'])
            : null;

        // As regras alinham o payload com as relações existentes e com os limites de stock.
        Validator::make($data, [
            'client_type' => ['nullable', Rule::in(['final', 'registered'])],
            'client_search' => ['nullable', 'string', 'max:255'],
            // Um cliente removido logicamente não pode ser escolhido numa nova venda.
            'client_id' => ['nullable', 'integer', Rule::exists('clients', 'id')->whereNull('deleted_at')],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'array'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id')->whereNull('deleted_at'),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'sale_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        return $data;
    }

    /**
     * Converte a escolha da interface para o client_id persistido.
     * Consumidor final não tem cliente associado; a opção registada usa o id
     * escolhido, ou null quando nenhum cliente foi seleccionado.
     */
    private function resolveClientId(array $saleData): ?int
    {
        // Consumidor final nunca aponta para um cliente; a escolha registada usa o ID validado.
        if (($saleData['client_type'] ?? 'final') !== 'registered') {
            return null;
        }

        return ! empty($saleData['client_id']) ? (int) $saleData['client_id'] : null;
    }

    /**
     * Bloqueia os produtos seleccionados, valida stock e prepara as linhas.
     * Os ids são ordenados antes do bloqueio para reduzir conflitos entre
     * operações simultâneas que tentem reservar os mesmos produtos.
     *
     * @return array{0: array<int, array{product_id: int, productName: string, quantity: int, unitPrice: string, lineTotal: string}>, 1: string, 2: Collection<int, Product>}
     */
    private function prepareItems(array $items): array
    {
        $productIds = collect($items)
            ->pluck('product_id')
            ->map(static fn ($id): int => (int) $id)
            ->unique()
            ->sort()
            ->values();

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        // Detecta produtos removidos entre a validação do formulário e a gravação.
        if ($products->count() !== $productIds->count()) {
            throw ValidationException::withMessages([
                'items' => 'Um ou mais produtos já não estão disponíveis.',
            ]);
        }

        $preparedItems = [];
        $totalCents = 0;

        foreach ($items as $item) {
            $product = $products->get((int) $item['product_id']);
            $quantity = (int) $item['quantity'];

            if ($product->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'items' => "Stock insuficiente para {$product->name} (disponível: {$product->quantity}).",
                ]);
            }

            // O preço é lido do catálogo no servidor; valores enviados pelo navegador são ignorados.
            [$unitPrice, $lineTotal] = $this->amounts($product, $quantity);
            $preparedItems[] = [
                'product_id' => $product->id,
                'productName' => $product->name,
                'quantity' => $quantity,
                'unitPrice' => $unitPrice,
                'lineTotal' => $lineTotal,
            ];
            $totalCents += (int) round((float) $lineTotal * 100);
        }

        return [
            $preparedItems,
            number_format($totalCents / 100, 2, '.', ''),
            $products,
        ];
    }

    /**
     * Calcula preço unitário e total da linha.
     *
     * Trabalha em cêntimos inteiros para evitar erros de arredondamento.
     * Devolve preço unitário e subtotal formatados com duas casas decimais,
     * prontos para serem gravados nos campos monetários.
     */
    private function amounts(Product $product, int $quantity): array
    {
        $unitInCents = (int) round((float) $product->sellingPrice * 100);
        $lineInCents = $unitInCents * $quantity;

        return [
            number_format($unitInCents / 100, 2, '.', ''),
            number_format($lineInCents / 100, 2, '.', ''),
        ];
    }

    /**
     * Calcula valor pago e troco.
     *
     * O valor pago tem de cobrir o total; o troco é a diferença.
     * A comparação também é feita em cêntimos inteiros para evitar diferenças
     * de arredondamento entre o total da venda e o valor recebido.
     */
    private function cashTender(string $total, mixed $amountPaid): array
    {
        $totalInCents = (int) round((float) $total * 100);
        $paidInCents = (int) round((float) $amountPaid * 100);

        if ($paidInCents < $totalInCents) {
            throw ValidationException::withMessages([
                'amount_paid' => 'O valor pago é menor que o total a pagar.',
            ]);
        }

        return [
            number_format($paidInCents / 100, 2, '.', ''),
            number_format(($paidInCents - $totalInCents) / 100, 2, '.', ''),
        ];
    }
}

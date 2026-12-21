<?php

// Controller administrativo responsável pelas operações de vendas.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use Dompdf\Dompdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * Lista as vendas (página de listagem).
     *
     * with('client') carrega os clientes de todas as vendas numa única consulta,
     * em vez de fazer uma consulta por linha (problema "N+1").
     * Ordena pela data da venda e, em caso de empate, pelo id mais recente.
     */
    public function index(): View
    {
        $sales = Sale::query()
            ->with('client')
            ->latest('saleDate')
            ->latest('id')
            ->paginate(15);

        return view('admin.sales.list.index', compact('sales'));
    }

    /**
     * Gera o relatório de vendas em PDF (Dompdf, A4 horizontal).
     *
     * Carrega também o cliente, para o relatório poder mostrar o nome.
     */
    public function report()
    {
        $sales = Sale::query()->with('client')->orderBy('id')->get();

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
     * Mostra o formulário de nova venda.
     *
     * Envia a lista de clientes e de produtos para os selects do formulário.
     * Procura entre os clientes um que se chame "consumidor final" (ou variantes),
     * para o formulário o poder pré-seleccionar.
     */
    public function create(): View
    {
        $clients = Client::query()
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'nif']);

        // Procura o cliente "genérico" pelo nome, ignorando maiúsculas e espaços.
        $consumidorFinal = $clients->first(function ($client) {
            $name = mb_strtolower(trim((string) $client->name));

            return in_array($name, ['consumidor final', 'cliente final', 'balcao', 'balcão'], true);
        });

        return view('admin.sales.create.index', [
            'sale' => null,
            'clients' => $clients,
            'consumidorFinalId' => $consumidorFinal?->id ?? '',
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'sellingPrice', 'quantity']),
        ]);
    }

    /**
     * Valida e grava uma nova venda.
     *
     * Tudo corre dentro de uma transação: se qualquer passo falhar (stock
     * insuficiente, valor pago curto...), nada fica gravado.
     */
    public function store(Request $request): RedirectResponse
    {
        $saleData = $this->validated($request);

        $sale = DB::transaction(function () use ($saleData): Sale {
            // lockForUpdate() bloqueia a linha do produto até ao fim da transação,
            // para duas vendas em simultâneo não usarem o mesmo stock.
            $product = Product::query()->lockForUpdate()->findOrFail($saleData['product_id']);
            $quantity = (int) ($saleData['quantity'] ?? 1);

            // Lança erro de validação se não houver stock suficiente.
            $this->checkStock($product, $quantity);

            // Preço unitário e total da linha (calculados em cêntimos).
            [$unitPrice, $lineTotal] = $this->amounts($product, $quantity);

            // Valor pago e troco; lança erro se o valor pago não cobrir o total.
            [$amountPaid, $change] = $this->payment($lineTotal, $saleData['amount_paid'] ?? 0);

            // Cabeçalho da venda.
            $sale = Sale::create([
                // CORRECÇÃO: o cliente nunca era gravado, por isso aparecia sempre
                // "Consumidor final". Agora grava o id (ou null se for consumidor final).
                'client_id' => $this->resolveClientId($saleData),
                'saleDate' => $saleData['sale_date'] ?? now(),
                'total' => $lineTotal,
                'amountPaid' => $amountPaid,
                'changeAmount' => $change,
                'notes' => $saleData['notes'] ?? null,
            ]);

            // Linha da venda. Guarda o nome e o preço do produto no momento da venda,
            // para o histórico não mudar se o produto for alterado mais tarde.
            $sale->items()->create([
                'product_id' => $product->id,
                'productName' => $product->name,
                'quantity' => $quantity,
                'unitPrice' => $unitPrice,
                'lineTotal' => $lineTotal,
            ]);

            // Retira do stock a quantidade vendida.
            $product->decrement('quantity', $quantity);

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Venda registada e paga com sucesso.');
    }

    /**
     * Mostra os detalhes de uma venda.
     *
     * Carrega o cliente, as linhas e o produto de cada linha.
     */
    public function show(Sale $sale): View
    {
        $sale->load(['client', 'items.product']);

        return view('admin.sales.details.index', compact('sale'));
    }

    /**
     * Mostra o formulário de edição.
     *
     * Carrega também o cliente, para o formulário o poder pré-seleccionar.
     */
    public function edit(Sale $sale): View
    {
        $sale->load(['client', 'items']);

        return view('admin.sales.edit.index', [
            'sale' => $sale,
            'clients' => Client::query()->orderBy('name')->get(['id', 'name', 'phone', 'nif']),
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'sellingPrice', 'quantity']),
        ]);
    }

    /**
     * Actualiza uma venda existente.
     *
     * Estratégia: devolve ao stock o que a venda antiga tinha tirado,
     * valida e aplica a venda nova, e tira o novo stock.
     */
    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $saleData = $this->validated($request);

        DB::transaction(function () use ($saleData, $sale): void {
            // Bloqueia a venda e carrega as linhas antigas.
            $lockedSale = Sale::query()->lockForUpdate()->with('items')->findOrFail($sale->id);

            // 1) Devolve ao stock o que a venda antiga tinha tirado.
            foreach ($lockedSale->items as $oldItem) {
                if ($oldItem->product_id) {
                    Product::whereKey($oldItem->product_id)->increment('quantity', $oldItem->quantity);
                }
            }

            // 2) Bloqueia o produto escolhido agora (pode ser o mesmo ou outro).
            $product = Product::query()->lockForUpdate()->findOrFail($saleData['product_id']);
            $quantity = (int) ($saleData['quantity'] ?? 1);

            // Se falhar, a transação reverte tudo, incluindo o stock devolvido acima.
            $this->checkStock($product, $quantity);

            [$unitPrice, $lineTotal] = $this->amounts($product, $quantity);
            [$amountPaid, $change] = $this->payment($lineTotal, $saleData['amount_paid'] ?? 0);

            // 3) Actualiza o cabeçalho.
            $lockedSale->update([
                // CORRECÇÃO: também grava o cliente na edição.
                'client_id' => $this->resolveClientId($saleData),
                'saleDate' => $saleData['sale_date'] ?? $lockedSale->saleDate,
                'total' => $lineTotal,
                'amountPaid' => $amountPaid,
                'changeAmount' => $change,
                'notes' => $saleData['notes'] ?? null,
            ]);

            // 4) Substitui as linhas antigas pela nova.
            $lockedSale->items()->delete();
            $lockedSale->items()->create([
                'product_id' => $product->id,
                'productName' => $product->name,
                'quantity' => $quantity,
                'unitPrice' => $unitPrice,
                'lineTotal' => $lineTotal,
            ]);

            // 5) Tira do stock a nova quantidade.
            $product->decrement('quantity', $quantity);
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Venda atualizada com sucesso.');
    }

    /**
     * Remove uma venda e repõe o stock.
     */
    public function destroy(Sale $sale): RedirectResponse
    {
        DB::transaction(function () use ($sale): void {
            $lockedSale = Sale::query()->lockForUpdate()->with('items')->findOrFail($sale->id);

            // Repõe o stock antes de remover a venda.
            foreach ($lockedSale->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('quantity', $item->quantity);
                }
            }

            $lockedSale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Venda removida com sucesso.');
    }

    /**
     * Recebe e valida apenas os campos aceites pelo formulário.
     *
     * Usar only() impede que campos inesperados cheguem ao resto do código.
     * Devolve o array já limpo.
     */
    private function validated(Request $request): array
    {
        $data = $request->only([
            'client_type',   // 'final' (consumidor final) ou 'registered' (cliente registado)
            'client_search', // texto da pesquisa de cliente (não é gravado)
            'client_id',     // id do cliente escolhido
            'sale_date',
            'product_id',
            'quantity',
            'amount_paid',
            'notes',
        ]);

        // Qualquer valor diferente de 'final' ou 'registered' vira 'final'.
        $data['client_type'] = in_array($data['client_type'] ?? null, ['final', 'registered'], true)
            ? $data['client_type']
            : 'final';

        $data['client_search'] = isset($data['client_search'])
            ? trim((string) $data['client_search'])
            : null;

        Validator::make($data, [
            'client_type' => ['nullable', Rule::in(['final', 'registered'])],
            'client_search' => ['nullable', 'string', 'max:255'],
            // O cliente tem de existir e não pode estar apagado (soft delete).
            'client_id' => ['nullable', 'integer', Rule::exists('clients', 'id')->whereNull('deleted_at')],
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
            // Regras que faltavam: sem elas, dava para enviar quantidade 0 ou negativa
            // (uma quantidade negativa aumentava o stock em vez de o diminuir).
            'quantity' => ['required', 'integer', 'min:1'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'sale_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        return $data;
    }

    /**
     * Decide que client_id gravar.
     *
     * - Consumidor final → null (a view mostra "Consumidor final").
     * - Cliente registado → o id escolhido no formulário.
     * - Se escolheu "registado" mas não seleccionou ninguém → null.
     */
    private function resolveClientId(array $saleData): ?int
    {
        if (($saleData['client_type'] ?? 'final') !== 'registered') {
            return null;
        }

        return ! empty($saleData['client_id']) ? (int) $saleData['client_id'] : null;
    }

    /**
     * Verifica se há stock suficiente; se não, devolve erro no campo "quantity".
     */
    private function checkStock(Product $product, int $quantity): void
    {
        if ($product->quantity < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Stock insuficiente (disponível: {$product->quantity}).",
            ]);
        }
    }

    /**
     * Calcula preço unitário e total da linha.
     *
     * Trabalha em cêntimos (inteiros) para evitar erros de arredondamento dos decimais.
     * Devolve [preço unitário, total da linha] como texto com 2 casas decimais.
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
     * Também em cêntimos, pelo mesmo motivo de cima.
     */
    private function payment(string $lineTotal, mixed $amountPaid): array
    {
        $totalInCents = (int) round((float) $lineTotal * 100);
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
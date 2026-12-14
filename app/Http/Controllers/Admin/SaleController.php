<?php

// Controller administrativo responsável pelas operações de vendas.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    // Lista os registros e envia os dados para a view.
    public function index(): View
    {
        $sales = Sale::query()->with('client')->latest('saleDate')->latest('id')->paginate(15);

        return view('admin.sales.list.index', compact('sales'));
    }
    public function report()
    {
        $sales = Sale::orderBy('id')->get();
        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('admin.sales.report.index', ['sales' => $sales])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-produtos.pdf"',
        ]);
    }


    // Exibe o formulário de criação.
    public function create(): View
    {
        $clients = Client::query()
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'nif']);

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

    // Valida e cria um novo registro.
    public function store(Request $request): RedirectResponse
    {
        $saleData = $this->validated($request);

        $sale = DB::transaction(function () use ($saleData): Sale {
            // Bloqueia o produto para duas vendas não usarem o mesmo stock.
            $product = Product::query()->lockForUpdate()->findOrFail($saleData['product_id']);
            $quantity = (int) ($saleData['quantity'] ?? 1);

            $this->checkStock($product, $quantity);

            [$unitPrice, $lineTotal] = $this->amounts($product, $quantity);
            [$amountPaid, $change] = $this->payment($lineTotal, $saleData['amount_paid'] ?? 0);

            $clientId = $this->resolveClientId($saleData);

            $sale = Sale::create([
                'client_id' => $clientId,
                'saleDate' => $saleData['sale_date'] ?? now(),
                'total' => $lineTotal,
                'amountPaid' => $amountPaid,
                'changeAmount' => $change,
                'notes' => $saleData['notes'] ?? null,
            ]);

            $sale->items()->create([
                'product_id' => $product->id,
                'productName' => $product->name,
                'quantity' => $quantity,
                'unitPrice' => $unitPrice,
                'lineTotal' => $lineTotal,
            ]);

            $product->decrement('quantity', $quantity);

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Venda registada e paga com sucesso.');
    }

    // Exibe os detalhes do registro.
    public function show(Sale $sale): View
    {
        $sale->load(['client', 'items.product']);

        return view('admin.sales.details.index', compact('sale'));
    }

    // Exibe o formulário de edição.
    public function edit(Sale $sale): View
    {
        $sale->load('items');

        return view('admin.sales.edit.index', [
            'sale' => $sale,
            'clients' => Client::query()->orderBy('name')->get(['id', 'name', 'phone', 'nif']),
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'sellingPrice', 'quantity']),
        ]);
    }

    // Atualiza o registro existente.
    public function update(Request $request, Sale $sale): RedirectResponse
    {
        $saleData = $this->validated($request);

        DB::transaction(function () use ($saleData, $sale): void {
            $lockedSale = Sale::query()->lockForUpdate()->with('items')->findOrFail($sale->id);

            // Devolve ao stock o que a venda antiga tinha tirado.
            foreach ($lockedSale->items as $oldItem) {
                if ($oldItem->product_id) {
                    Product::whereKey($oldItem->product_id)->increment('quantity', $oldItem->quantity);
                }
            }

            $product = Product::query()->lockForUpdate()->findOrFail($saleData['product_id']);
            $quantity = (int) ($saleData['quantity'] ?? 1);

            // Se falhar, a transação reverte tudo, incluindo o stock devolvido.
            $this->checkStock($product, $quantity);

            [$unitPrice, $lineTotal] = $this->amounts($product, $quantity);
            [$amountPaid, $change] = $this->payment($lineTotal, $saleData['amount_paid'] ?? 0);

            $clientId = $this->resolveClientId($saleData);

            $lockedSale->update([
                'client_id' => $clientId,
                'saleDate' => $saleData['sale_date'] ?? $lockedSale->saleDate,
                'total' => $lineTotal,
                'amountPaid' => $amountPaid,
                'changeAmount' => $change,
                'notes' => $saleData['notes'] ?? null,
            ]);

            $lockedSale->items()->delete();
            $lockedSale->items()->create([
                'product_id' => $product->id,
                'productName' => $product->name,
                'quantity' => $quantity,
                'unitPrice' => $unitPrice,
                'lineTotal' => $lineTotal,
            ]);

            $product->decrement('quantity', $quantity);
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Venda atualizada com sucesso.');
    }

    // Remove o registro.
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

    // Recebe e valida apenas os campos aceitos pelo formulário.
    private function validated(Request $request): array
    {
        $data = $request->only([
            'client_type',
            'client_search',
            'client_id',
            'sale_date',
            'product_id',
            'quantity',
            'amount_paid',
            'notes',
        ]);

        $data['client_type'] = in_array($data['client_type'] ?? null, ['final', 'registered'], true)
            ? $data['client_type']
            : 'final';

        $data['client_search'] = isset($data['client_search'])
            ? trim((string) $data['client_search'])
            : null;

        Validator::make($data, [
            'client_type' => ['nullable', Rule::in(['final', 'registered'])],
            'client_search' => ['nullable', 'string', 'max:255'],
            'client_id' => ['nullable', 'integer', Rule::exists('clients', 'id')->whereNull('deleted_at')],
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
        ])->validate();

        return $data;
    }

    // Determina o client_id conforme o tipo de cliente e o termo pesquisado.
    private function resolveClientId(array $saleData): ?int
    {
        if (($saleData['client_type'] ?? 'final') !== 'registered') {
            return !empty($saleData['client_id']) ? (int) $saleData['client_id'] : null;
        }

        $term = trim((string) ($saleData['client_search'] ?? ''));

        if ($term !== '') {
            $client = Client::query()
                ->where('nif', $term)
                ->orWhere('phone', $term)
                ->orWhere('name', 'like', "%{$term}%")
                ->orderByRaw('CASE WHEN nif = ? OR phone = ? THEN 0 ELSE 1 END', [$term, $term])
                ->first();

            if ($client) {
                return (int) $client->id;
            }
        }

        return !empty($saleData['client_id']) ? (int) $saleData['client_id'] : null;
    }

    // Verifica se há stock suficiente.
    private function checkStock(Product $product, int $quantity): void
    {
        if ($product->quantity < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Stock insuficiente (disponível: {$product->quantity}).",
            ]);
        }
    }

    // Calcula em cêntimos para evitar erros de arredondamento.
    private function amounts(Product $product, int $quantity): array
    {
        $unitInCents = (int) round((float) $product->sellingPrice * 100);
        $lineInCents = $unitInCents * $quantity;

        return [
            number_format($unitInCents / 100, 2, '.', ''),
            number_format($lineInCents / 100, 2, '.', ''),
        ];
    }

    // O pagamento é feito na venda, o valor pago tem de cobrir o total e o troco é a diferença.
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

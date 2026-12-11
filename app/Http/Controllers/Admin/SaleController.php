<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SaleController extends Controller
{
    // Lista vendas com cliente e total já pago.
    public function index(): View
    {
        $sales = Sale::query()->with('client')->withSum('payments', 'amount')->latest('saleDate')->latest('id')->paginate(15);

        return view('admin.sales.list.index', compact('sales'));
    }

    public function create(): View
    {
        // Carrega clientes e produtos para os campos do formulário.
        return view('admin.sales.create.index', [
            'sale' => null,
            'clients' => Client::query()->orderBy('name')->get(['id', 'name']),
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'sellingPrice']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Recebe apenas os campos aceitos pelo formulário.
        $saleData = $request->only(['client_id', 'sale_date', 'product_id', 'quantity', 'notes']);
        Validator::make($saleData, [
            'client_id' => ['nullable', 'integer', Rule::exists('clients_tables', 'id')->whereNull('deleted_at')],
            'sale_date' => ['required', 'date'],
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        // A venda e o item são gravados juntos para evitar dados incompletos.
        $sale = DB::transaction(function () use ($saleData): Sale {
            // Converte o preço para cêntimos para evitar erros de arredondamento.
            $product = Product::query()->findOrFail($saleData['product_id']);
            $unitPriceInCents = (int) round((float) $product->sellingPrice * 100);
            $lineTotalInCents = $unitPriceInCents * (int) $saleData['quantity'];
            $sale = Sale::create([
                'client_id' => $saleData['client_id'] ?? null,
                'saleDate' => $saleData['sale_date'],
                'total' => number_format($lineTotalInCents / 100, 2, '.', ''),
                'notes' => $saleData['notes'] ?? null,
            ]);
            $sale->items()->create([
                'product_id' => $product->id,
                'productName' => $product->name,
                'quantity' => $saleData['quantity'],
                'unitPrice' => number_format($unitPriceInCents / 100, 2, '.', ''),
                'lineTotal' => number_format($lineTotalInCents / 100, 2, '.', ''),
            ]);

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Venda criada com sucesso.');
    }

    public function show(Sale $sale): View
    {
        // Carrega todas as relações necessárias à tela de detalhes.
        $sale->load([
            'client',
            'items.product',
            'payments' => fn (HasMany $query) => $query->latest('paidAt')->latest('id'),
        ]);

        return view('admin.sales.details.index', compact('sale'));
    }

    public function edit(Sale $sale): View
    {
        // Carrega o item atual e as opções disponíveis para edição.
        $sale->load('items');

        return view('admin.sales.edit.index', [
            'sale' => $sale,
            'clients' => Client::query()->orderBy('name')->get(['id', 'name']),
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'sellingPrice']),
        ]);
    }

    public function update(Request $request, Sale $sale): RedirectResponse
    {
        // Recebe apenas os campos aceitos pelo formulário.
        $saleData = $request->only(['client_id', 'sale_date', 'product_id', 'quantity', 'notes']);
        Validator::make($saleData, [
            'client_id' => ['nullable', 'integer', Rule::exists('clients_tables', 'id')->whereNull('deleted_at')],
            'sale_date' => ['required', 'date'],
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        // Bloqueia a venda durante a atualização e recria o item atualizado.
        DB::transaction(function () use ($saleData, $sale): void {
            $lockedSale = Sale::query()->lockForUpdate()->findOrFail($sale->id);
            $product = Product::query()->findOrFail($saleData['product_id']);
            $unitPriceInCents = (int) round((float) $product->sellingPrice * 100);
            $lineTotalInCents = $unitPriceInCents * (int) $saleData['quantity'];

            $lockedSale->update([
                'client_id' => $saleData['client_id'] ?? null,
                'saleDate' => $saleData['sale_date'],
                'total' => number_format($lineTotalInCents / 100, 2, '.', ''),
                'notes' => $saleData['notes'] ?? null,
            ]);
            $lockedSale->items()->delete();
            $lockedSale->items()->create([
                'product_id' => $product->id,
                'productName' => $product->name,
                'quantity' => $saleData['quantity'],
                'unitPrice' => number_format($unitPriceInCents / 100, 2, '.', ''),
                'lineTotal' => number_format($lineTotalInCents / 100, 2, '.', ''),
            ]);
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Venda atualizada com sucesso.');
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        // Bloqueia a venda durante a remoção para proteger a operação.
        DB::transaction(function () use ($sale): void {
            $lockedSale = Sale::query()->lockForUpdate()->findOrFail($sale->id);
            $lockedSale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Venda removida com sucesso.');
    }
}

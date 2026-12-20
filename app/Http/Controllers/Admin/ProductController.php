<?php

// Controller administrativo responsável pelas operações de produtos.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Supplier;
use Dompdf\Dompdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // Lista os registros e envia os dados para a view.
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->string('search')->trim()->toString(),
            'status' => $request->string('status')->toString(),
            'supplier_id' => $request->input('supplier_id'),
            'categories_id' => $request->input('categories_id'),
        ];

        $statusOptions = [
            '' => 'Todos',
            'in_stock' => 'Em stock',
            'low_stock' => 'Stock baixo',
            'out_of_stock' => 'Sem stock',
            'expired' => 'Vencido',
        ];

        $today = Carbon::today()->toDateString();
        $expirationLimit = Carbon::today()->addDays(7)->toDateString();
        $lowStockThreshold = 5;

        $query = Product::query()
            ->with(['category', 'subcategory', 'supplier'])
            ->latest();

        if ($filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        if (! empty($filters['categories_id'])) {
            $query->where('categories_id', $filters['categories_id']);
        }

        if ($filters['status'] === 'expired') {
            $query->whereNotNull('expirationDate')
                ->where('expirationDate', '<', $today);
        } elseif ($filters['status'] === 'out_of_stock') {
            $query->where('quantity', '<=', 0);
        } elseif ($filters['status'] === 'low_stock') {
            $query->where('quantity', '>', 0)
                ->where('quantity', '<=', $lowStockThreshold);
        } elseif ($filters['status'] === 'in_stock') {
            $query->where('quantity', '>', $lowStockThreshold);
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.list.index', compact(
            'products',
            'categories',
            'suppliers',
            'filters',
            'statusOptions',
            'today',
            'expirationLimit',
            'lowStockThreshold'
        ));
    }

    // Gera o relatório em PDF.
    public function report()
    {
        $products = Product::with(['category', 'subcategory', 'supplier'])->orderBy('name')->get();

        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('admin.products.report.index', ['products' => $products])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-produtos.pdf"',
        ]);
    }

    // Exibe o formulário de criação.
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.create.index', compact('categories', 'subcategories', 'suppliers'));
    }

    // Valida e cria um novo registro.
    public function store(Request $request)
    {
        if ($request->has('purchasePrice')) {
            $request->merge(['purchasePrice' => str_replace(',', '.', (string) $request->input('purchasePrice'))]);
        }

        if ($request->has('sellingPrice')) {
            $request->merge(['sellingPrice' => str_replace(',', '.', (string) $request->input('sellingPrice'))]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'categories_id' => ['required', 'integer', 'exists:categories,id'],
            'subcategory_id' => [
                'required',
                'integer',
                Rule::exists('subcategories', 'id')->where(
                    function (Builder $query) use ($request): void {
                        $query->where('category_id', $request->input('categories_id'));
                    }
                ),
            ],
            'purchasePrice' => ['required', 'numeric', 'min:0'],
            'sellingPrice' => ['required', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:0'],
            'brand' => ['nullable', 'string', 'max:255'],
            'manufacturingDate' => ['nullable', 'date'],
            'expirationDate' => ['nullable', 'date'],
        ]);

        Product::create($request->only([
            'name',
            'supplier_id',
            'categories_id',
            'subcategory_id',
            'purchasePrice',
            'sellingPrice',
            'quantity',
            'manufacturingDate',
            'expirationDate',
            'brand',
        ]));

        return redirect()->route('products.index')->with('success', 'Produto cadastrado com sucesso.');
    }

    // Exibe os detalhes do registro.
    public function show(Product $product)
    {
        return view('admin.products.details.index', compact('product'));
    }

    // Exibe o formulário de edição.
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.edit.index', compact('product', 'categories', 'subcategories', 'suppliers'));
    }

    // Atualiza o registro existente.
    public function update(Request $request, Product $product)
    {
        if ($request->has('purchasePrice')) {
            $request->merge(['purchasePrice' => str_replace(',', '.', (string) $request->input('purchasePrice'))]);
        }

        if ($request->has('sellingPrice')) {
            $request->merge(['sellingPrice' => str_replace(',', '.', (string) $request->input('sellingPrice'))]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'categories_id' => ['required', 'integer', 'exists:categories,id'],
            'subcategory_id' => [
                'required',
                'integer',
                Rule::exists('subcategories', 'id')->where(
                    function (Builder $query) use ($request): void {
                        $query->where('category_id', $request->input('categories_id'));
                    }
                ),
            ],
            'purchasePrice' => ['required', 'numeric', 'min:0'],
            'sellingPrice' => ['required', 'numeric', 'min:0'],
            'quantity' => ['nullable', 'integer', 'min:0'],
            'brand' => ['nullable', 'string', 'max:255'],
            'manufacturingDate' => ['nullable', 'date'],
            'expirationDate' => ['nullable', 'date'],
        ]);

        $data = $request->only([
            'name',
            'brand',
            'supplier_id',
            'categories_id',
            'subcategory_id',
            'purchasePrice',
            'sellingPrice',
            'quantity',
            'expirationDate',
            'manufacturingDate',
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    // Remove o registro.
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produto removido com sucesso.');
    }

    // Gera o relatório individual em PDF.
    public function downloadPdf(Product $product)
    {
        $product->load(['category', 'subcategory', 'supplier']);

        $dompdf = new Dompdf;
        $dompdf->loadHtml(
            view('admin.products.single-report.index', compact('product'))->render(),
            'UTF-8'
        );
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="ficha-produto-'.$product->id.'.pdf"',
        ]);
    }
}
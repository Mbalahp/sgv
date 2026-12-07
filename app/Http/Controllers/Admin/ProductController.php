<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\Supplier;
use Dompdf\Dompdf;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'subcategory', 'supplier'])->latest()->paginate(15);

        return view('admin.products.list.index', compact('products'));
    }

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

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.create.index', compact('categories', 'subcategories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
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
        ]);

        Product::create($request->only([
            'name',
            'supplier_id',
            'categories_id',
            'subcategory_id',
            'sellingPrice',
            'purchasePrice',
            'quantity',
            'expirationDate',
            'entryDate',
        ]));

        return redirect()->route('products.index')->with('success', 'Produto cadastrado com sucesso.');
    }

    public function show(Product $product)
    {
        return view('admin.products.details.index', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $subcategories = Subcategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.products.edit.index', compact('product', 'categories', 'subcategories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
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
        ]);

        $product->update($request->only([
            'name',
            'supplier_id',
            'categories_id',
            'subcategory_id',
            'sellingPrice',
            'purchasePrice',
            'quantity',
            'expirationDate',
            'entryDate',
        ]));

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produto removido com sucesso.');
    }
}

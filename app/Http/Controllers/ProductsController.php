<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Suppliers;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Products::latest()->paginate(15);

        return view('admin.products.list.index', compact('products'));
    }

    public function report()
    {
        $products = Products::with('supplier')->orderBy('name')->get();

        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('admin.products.report', ['products' => $products])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-produtos.pdf"',
        ]);
    }

    public function create()
    {
        $suppliers = Suppliers::orderBy('name')->get();

        return view('admin.products.create.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        Products::create($request->only([
            'name',
            'supplier_id',
            'sellingPrice',
            'purchasePrice',
            'quantity',
            'expirationDate',
            'entryDate',
        ]));

        return redirect()->route('products.index')->with('success', 'Produto cadastrado com sucesso.');
    }

    public function show(Products $product)
    {
        return view('admin.products.show.index', compact('product'));
    }

    public function edit(Products $product)
    {
        $suppliers = Suppliers::orderBy('name')->get();

        return view('admin.products.edit.index', compact('product', 'suppliers'));
    }

    public function update(Request $request, Products $product)
    {
        $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
        ]);

        $product->update($request->only([
            'name',
            'supplier_id',
            'sellingPrice',
            'purchasePrice',
            'quantity',
            'expirationDate',
            'entryDate',
        ]));

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Products $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produto removido com sucesso.');
    }
}

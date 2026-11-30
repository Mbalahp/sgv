<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;


class ProductsController extends Controller
{
    public function index()
    {
        $products = Products::latest()->paginate(15);

        return view('admin.products.list.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create.index');
    }

    public function store(Request $request)
    {
        Products::create($request->only([
            'name',
            'sellingPrice',
            'purchasePrice',
            'quantity',
            'expirationDate',
            'entryDate'
        ]));

        return redirect()->route('products.index')->with('success', 'Produto cadastrado com sucesso.');
    }

    public function show(Products $product)
    {
        return view('admin.products.show.index', compact('product'));
    }

    public function edit(Products $product)
    {
        return view('admin.products.edit.index', compact('product'));
    }

    public function update(Request $request, Products $product)
    {
        $product->update($request->only([
            'name',
            'sellingPrice',
            'purchasePrice',
            'quantity',
            'expirationDate',
            'entryDate'
        ]));

        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso.');
    }

    public function destroy(Products $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produto removido com sucesso.');
    }
}

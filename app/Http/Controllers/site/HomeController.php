<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Mostra a loja pública com produtos paginados e respectivas categorias.
     * A ordenação pelo nome mantém o catálogo previsível entre páginas.
     */
    public function home(): View
    {
        $products = Product::query()
            ->with('category')
            ->orderBy('name')
            ->paginate(12);

        return view('site.home.dashboard.index', compact('products'));
    }

    /** Mostra os dados reais do produto identificado pelo código da loja. */
    public function show(Product $product): View
    {
        $product->load(['category', 'subcategory']);

        return view('site.home.show.index', compact('product'));
    }

    /** Apresenta a página pública de consulta do estado do pedido de fornecedor. */
    public function check()
    {
        return view('site.check.index');
    }

    /** Abre o formulário público para candidatura de fornecedor. */
    public function registerForn()
    {
        return view('site.register.index');
    }
}

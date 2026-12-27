<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function home(): View
    {
        $products = Product::query()
            ->with('category')
            ->orderBy('name')
            ->paginate(12);

        return view('site.home.index', compact('products'));
    }

    public function check()
    {
        return view('site.check.index');
    }

    public function resgiterForn()
    {
        return view('site.register.index');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubcategoryController extends Controller
{
    public function index(): View
    {
        $subcategories = Subcategory::with('category')->latest()->paginate(10);

        return view('admin.subCategories.list.index', compact('subcategories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.subCategories.create.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        Subcategory::create($request->only([
            'category_id',
            'name',
            'description',
        ]));

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria criada com sucesso.');
    }

    public function show(Subcategory $subcategory): View
    {
        $subcategory->load('category');

        return view('admin.subCategories.details.index', compact('subcategory'));
    }

    public function edit(Subcategory $subcategory): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.subCategories.edit.index', compact('subcategory', 'categories'));
    }

    public function update(Request $request, Subcategory $subcategory): RedirectResponse
    {
        $subcategory->update($request->only([
            'category_id',
            'name',
            'description',
        ]));

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria atualizada com sucesso.');
    }

    public function destroy(Subcategory $subcategory): RedirectResponse
    {
        $subcategory->delete();

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria removida com sucesso.');
    }
}

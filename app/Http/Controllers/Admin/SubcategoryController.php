<?php

// Controller administrativo responsável pelas operações de subcategorias.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubcategoryController extends Controller
{
    // Lista subcategorias com a categoria pai associada.
    public function index()
    {
        $subcategories = Subcategory::with('category')->latest()->paginate(10);
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('admin.subCategories.list.index', compact('subcategories', 'categories'));
    }

    // Gera o relatório em PDF.
    public function report()
    {
        // Obtém subcategorias e categorias para montar o relatório PDF.
        $subcategories = Subcategory::with('category')->orderBy('name')->get();
        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('admin.subCategories.report.index', ['subcategories' => $subcategories])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-subcategorias.pdf"',
        ]);
    }

    // Exibe o formulário de criação.
    public function create()
    {
        // Carrega as categorias disponíveis para o formulário.
        $categories = Category::orderBy('name')->get();

        return view('admin.subCategories.create.index', compact('categories'));
    }

    // Valida e cria um novo registro.
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:subcategories,name'],
        ], [
            'name.unique' => 'Este nome já está cadastrado.',
        ]);

        // Cria a subcategoria com os campos aceitos pelo formulário.
        Subcategory::create($request->only([
            'category_id',
            'name',
            'description',
        ]));

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria criada com sucesso.');
    }

    // Exibe os detalhes do registro.
    public function show(Subcategory $subcategory)
    {
        // Carrega a categoria pai antes de exibir os detalhes.
        $subcategory->load('category');

        return view('admin.subCategories.details.index', compact('subcategory'));
    }

    // Exibe o formulário de edição.
    public function edit(Subcategory $subcategory)
    {
        // Carrega categorias para permitir trocar a categoria pai.
        $categories = Category::orderBy('name')->get();

        return view('admin.subCategories.edit.index', compact('subcategory', 'categories'));
    }

    // Atualiza o registro existente.
    public function update(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('subcategories', 'name')->ignore($subcategory->id)],
        ], [
            'name.unique' => 'Este nome já está cadastrado.',
        ]);

        // Atualiza a subcategoria com os campos aceitos pelo formulário.
        $subcategory->update($request->only([
            'category_id',
            'name',
            'description',
        ]));

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria atualizada com sucesso.');
    }

    // Remove o registro.
    public function destroy(Subcategory $subcategory)
    {
        // Remove a subcategoria e redireciona com mensagem de sucesso.
        $subcategory->delete();

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria removida com sucesso.');
    }
}

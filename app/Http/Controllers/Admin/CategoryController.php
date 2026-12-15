<?php

// Controller administrativo responsável pelas operações de categorias.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Lista categorias paginadas para a tabela administrativa.
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('admin.categories.list.index', compact('categories'));
    }

    // Gera o relatório em PDF.
    public function report(): Response
    {
        // Obtém todas as categorias por nome antes de gerar o PDF.
        $categories = Category::orderBy('name')->get();

        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('admin.categories.report.index', ['categories' => $categories])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-categorias.pdf"',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Exibe o formulário vazio de criação.
        return view('admin.categories.create.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ], [
            'name.unique' => 'Este nome já está cadastrado.',
        ]);

        // Mantém apenas os campos preenchidos no formulário.
        Category::create($request->only([
            'name',
            'description',
        ]));

        return redirect()->route('categories.index')->with('success', 'Categoria criada com sucesso.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        // Usa o route model binding para mostrar os dados da categoria.
        return view('admin.categories.details.index', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        // Envia a categoria existente para o formulário de edição.
        return view('admin.categories.edit.index', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
        ], [
            'name.unique' => 'Este nome já está cadastrado.',
        ]);

        // Atualiza somente os campos aceitos pelo formulário.
        $category->update($request->only([
            'name',
            'description',
        ]));

        return redirect()->route('categories.index')->with('success', 'Categoria atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Remove a categoria e redireciona com mensagem de sucesso.
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Categoria excluída com sucesso.');
    }
}

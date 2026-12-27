<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Mostra a listagem administrativa, começando pelas categorias mais recentes.
     * A paginação limita a quantidade enviada à tabela em cada carregamento.
     */
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('admin.categories.list.index', compact('categories'));
    }

    /**
     * Cria um relatório PDF com as categorias em ordem alfabética.
     * A view gera o HTML e o Dompdf converte-o para uma página A4 horizontal.
     */
    public function report(): Response
    {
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

    /** Abre o formulário vazio de criação de categoria. */
    public function create()
    {
        return view('admin.categories.create.index');
    }

    /**
     * Valida o nome e grava os campos permitidos da categoria.
     * O nome tem de ser único para evitar categorias duplicadas na listagem.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ], [
            'name.unique' => 'Este nome já está cadastrado.',
        ]);

        // Apenas estes campos do pedido são aceites para criação.
        Category::create($request->only([
            'name',
            'description',
        ]));

        return redirect()->route('categories.index')->with('success', 'Categoria criada com sucesso.');

    }

    /** Mostra os dados da categoria resolvida automaticamente pela rota. */
    public function show(Category $category)
    {
        return view('admin.categories.details.index', compact('category'));
    }

    /** Abre o formulário com os dados actuais da categoria. */
    public function edit(Category $category)
    {
        return view('admin.categories.edit.index', compact('category'));
    }

    /**
     * Valida e actualiza a categoria existente.
     * A regra de unicidade ignora a própria categoria para permitir conservar o nome.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
        ], [
            'name.unique' => 'Este nome já está cadastrado.',
        ]);

        // Apenas os campos editáveis do formulário são actualizados.
        $category->update($request->only([
            'name',
            'description',
        ]));

        return redirect()->route('categories.index')->with('success', 'Categoria atualizada com sucesso.');
    }

    /** Remove logicamente a categoria e regressa à listagem com confirmação. */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Categoria excluída com sucesso.');
    }
}

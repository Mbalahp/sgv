<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubcategoryController extends Controller
{
    /**
     * Lista subcategorias com a categoria pai já carregada e prepara as opções
     * usadas pelo filtro da tabela administrativa.
     */
    public function index()
    {
        $subcategories = Subcategory::with('category')->latest()->paginate(10);
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('admin.subCategories.list.index', compact('subcategories', 'categories'));
    }

    /**
     * Gera um PDF com cada subcategoria e a respectiva categoria.
     * A ordenação e as relações são preparadas antes da conversão pelo Dompdf.
     */
    public function report()
    {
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

    /** Abre o formulário e carrega as categorias disponíveis para associação. */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.subCategories.create.index', compact('categories'));
    }

    /**
     * Valida os dados e cria uma subcategoria associada à categoria escolhida.
     * O nome é único para manter as opções administrativas sem duplicados.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:subcategories,name'],
        ], [
            'name.unique' => 'Este nome já está cadastrado.',
        ]);

        // Só os campos previstos para a subcategoria são gravados.
        Subcategory::create($request->only([
            'category_id',
            'name',
            'description',
        ]));

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria criada com sucesso.');
    }

    /** Mostra a subcategoria e carrega a sua categoria para a página de detalhes. */
    public function show(Subcategory $subcategory)
    {
        $subcategory->load('category');

        return view('admin.subCategories.details.index', compact('subcategory'));
    }

    /** Abre a edição com a subcategoria actual e as categorias disponíveis. */
    public function edit(Subcategory $subcategory)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.subCategories.edit.index', compact('subcategory', 'categories'));
    }

    /**
     * Valida e actualiza a subcategoria.
     * A regra de nome único ignora o próprio registo durante a edição.
     */
    public function update(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('subcategories', 'name')->ignore($subcategory->id)],
        ], [
            'name.unique' => 'Este nome já está cadastrado.',
        ]);

        // A associação e os detalhes são limitados aos campos editáveis.
        $subcategory->update($request->only([
            'category_id',
            'name',
            'description',
        ]));

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria atualizada com sucesso.');
    }

    /** Remove logicamente a subcategoria e volta à listagem. */
    public function destroy(Subcategory $subcategory)
    {
        $subcategory->delete();

        return redirect()->route('subcategories.index')->with('success', 'Subcategoria removida com sucesso.');
    }
}

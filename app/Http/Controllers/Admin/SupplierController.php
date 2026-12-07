<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $supplier = Supplier::latest()->get();

        return view('admin.suppliers.list.index', compact('supplier'));
    }

    public function report()
    {
        $suppliers = Supplier::orderBy('name')->get();

        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('admin.suppliers.report.index', ['suppliers' => $suppliers])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-fornecedores.pdf"',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.suppliers.create.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Supplier::create($request->only([
            'name',
            'email',
            'phone',
            'nif',
            'address',
        ]));

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        return view('admin.suppliers.details.index', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit.index', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($request->only([
            'name',
            'email',
            'phone',
            'nif',
            'address',
        ]));

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor editado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor removido com sucesso.');
    }
}

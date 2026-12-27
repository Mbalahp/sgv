<?php

// Controller administrativo responsável pelas operações de fornecedores.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Lista todos os fornecedores para a tabela administrativa.
    public function index()
    {
        $supplier = Supplier::latest()->get();

        return view('admin.suppliers.list.index', compact('supplier'));
    }

    // Gera o relatório em PDF.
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

    // Exibe o formulário vazio de criação.
    public function create()
    {
        return view('admin.suppliers.create.index');
    }

    public function store(Request $request)
    {
        Supplier::create($request->only([
            'name',
            'email',
            'phone',
            'status',
            'nif',
            'code',
            'address',
        ]));

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor criado com sucesso.');
    }

    // Usa o route model binding para exibir o fornecedor.
    public function show(Supplier $supplier)
    {
        return view('admin.suppliers.details.index', compact('supplier'));
    }

    // Envia o fornecedor existente para o formulário de edição.
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit.index', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($request->only([
            'name',
            'email',
            'phone',
            'nif',
            'code',
            'status',
            'address',
        ]));

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor editado com sucesso.');
    }

    // Remove o fornecedor e redireciona com mensagem de sucesso.
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor removido com sucesso.');
    }

    // Recebe o pedido de registo feito pelo fornecedor na página pública.
    public function storeRequest(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:suppliers,email',
            'phone'       => 'required|string|max:30',
            'nif'         => 'required|string|max:50',
            'address'     => 'required|string|max:255',
        ]);

        // Gera um código único (sem 0, O, 1, I, L para não haver confusão no papel).
        $alfabeto = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

        do {
            $parte = '';
            for ($i = 0; $i < 6; $i++) {
                $parte .= $alfabeto[random_int(0, strlen($alfabeto) - 1)];
            }
            $code = 'FORN-' . $parte . now()->format('y');
        } while (Supplier::withTrashed()->where('code', $code)->exists());

        $data['status'] = 'pendente';
        $data['code'] = $code;

        $supplier = Supplier::create($data);

        // Vai direto para a ficha de registo imprimível.
        return redirect()->route('supplier.sheet', $supplier->code);
    }

    // Ficha de registo imprimível do pedido.
    public function sheet(string $code)
    {
        $supplier = Supplier::where('code', strtoupper($code))->firstOrFail();

        return view('site.code.index', compact('supplier'));
    }

    // Aceita o pedido do fornecedor.
    public function approve(Supplier $supplier)
    {
        $supplier->status = 'aprovado';
        $supplier->save();

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor aceite com sucesso.');
    }

    // Rejeita o pedido do fornecedor.
    public function reject(Supplier $supplier)
    {
        $supplier->status = 'rejeitado';
        $supplier->save();

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor rejeitado.');
    }

    // Consulta o estado do pedido apenas pelo código.
    // Consulta o estado do pedido por código, nome, email ou NIF.
    public function checkStatus(Request $request)
    {
        $request->validate([
            'search' => 'required|string|max:255',
        ]);

        $term = trim($request->search);
        $upperTerm = mb_strtoupper($term);
        $lowerTerm = mb_strtolower($term);
        $nifDigits = preg_replace('/\D+/', '', $term);

        $supplier = Supplier::query()
            ->where(function ($query) use ($term, $upperTerm, $lowerTerm, $nifDigits) {
                $query->whereRaw('UPPER(code) = ?', [$upperTerm])
                    ->orWhereRaw('LOWER(email) = ?', [$lowerTerm])
                    ->orWhere('name', 'like', '%' . $term . '%')
                    ->orWhere('nif', 'like', '%' . $term . '%');

                if ($nifDigits !== '' && strlen($nifDigits) >= 4) {
                    $query->orWhereRaw(
                        "REPLACE(REPLACE(REPLACE(nif, '.', ''), '-', ''), ' ', '') LIKE ?",
                        ['%' . $nifDigits . '%']
                    );
                }
            })
            ->latest()
            ->first();

        if (! $supplier) {
            return redirect()->route('check')->withInput()->with('estado', [
                'type' => 'danger',
                'text' => 'Nenhum pedido encontrado. Confirme o código, nome da empresa, email ou NIF.',
            ]);
        }

        $estado = match ($supplier->status) {
            'aprovado'  => ['type' => 'success', 'text' => 'O seu pedido foi aceite! Entraremos em contacto consigo.'],
            'rejeitado' => ['type' => 'danger',  'text' => 'Lamentamos, o seu pedido foi rejeitado.'],
            default     => ['type' => 'warning', 'text' => 'O seu pedido está em análise.'],
        };

        return view('site.check.index', compact('supplier', 'estado'));
    }
}

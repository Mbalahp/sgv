<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /** Lista os fornecedores mais recentes no painel administrativo. */
    public function index()
    {
        $supplier = Supplier::latest()->get();

        return view('admin.suppliers.list.index', compact('supplier'));
    }

    /**
     * Gera um relatório PDF com os fornecedores ordenados pelo nome.
     * O conteúdo é renderizado numa view e convertido para A4 horizontal.
     */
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

    /** Abre o formulário administrativo para criar um fornecedor. */
    public function create()
    {
        return view('admin.suppliers.create.index');
    }

    /**
     * Cria um fornecedor a partir dos campos permitidos do formulário.
     * O método devolve o utilizador à listagem com uma confirmação.
     */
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

    /** Mostra os dados do fornecedor resolvido pela rota. */
    public function show(Supplier $supplier)
    {
        return view('admin.suppliers.details.index', compact('supplier'));
    }

    /** Abre a edição preenchida com os dados do fornecedor seleccionado. */
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit.index', compact('supplier'));
    }

    /** Actualiza apenas os campos de fornecedor aceites pelo formulário. */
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

    /** Remove logicamente o fornecedor e regressa à listagem. */
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor removido com sucesso.');
    }

    /**
     * Recebe uma candidatura pública de fornecedor.
     * Depois de validar os contactos, cria um código de consulta que evita
     * caracteres visualmente ambíguos e deixa o pedido em estado pendente.
     */
    public function storeRequest(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:suppliers,email',
            'phone' => 'required|string|max:30',
            'nif' => 'required|string|max:50',
            'address' => 'required|string|max:255',
        ]);

        // O alfabeto exclui caracteres parecidos para facilitar a leitura
        // do código impresso. A consulta inclui registos apagados para que
        // um código anterior nunca seja reutilizado.
        $alfabeto = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

        do {
            $parte = '';
            for ($i = 0; $i < 6; $i++) {
                $parte .= $alfabeto[random_int(0, strlen($alfabeto) - 1)];
            }
            $code = 'FORN-'.$parte.now()->format('y');
        } while (Supplier::withTrashed()->where('code', $code)->exists());

        $data['status'] = 'pendente';
        $data['code'] = $code;

        $supplier = Supplier::create($data);

        // A ficha devolve o código ao fornecedor e pode ser impressa para consulta.
        return redirect()->route('supplier.sheet', $supplier->code);
    }

    /** Mostra a ficha imprimível correspondente ao código de candidatura. */
    public function sheet(string $code)
    {
        $supplier = Supplier::where('code', strtoupper($code))->firstOrFail();

        return view('site.code.index', compact('supplier'));
    }

    /** Marca a candidatura como aprovada e regressa à listagem administrativa. */
    public function approve(Supplier $supplier)
    {
        $supplier->status = 'aprovado';
        $supplier->save();

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor aceite com sucesso.');
    }

    /** Marca a candidatura como rejeitada e regressa à listagem administrativa. */
    public function reject(Supplier $supplier)
    {
        $supplier->status = 'rejeitado';
        $supplier->save();

        return redirect()->route('suppliers.index')->with('success', 'Fornecedor rejeitado.');
    }

    /**
     * Procura uma candidatura pelo código, nome, email ou NIF.
     * A comparação ignora maiúsculas no código/email e permite NIF com
     * pontuação ou espaços, para aceitar os formatos usados nos documentos.
     */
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
                    ->orWhere('name', 'like', '%'.$term.'%')
                    ->orWhere('nif', 'like', '%'.$term.'%');

                if ($nifDigits !== '' && strlen($nifDigits) >= 4) {
                    $query->orWhereRaw(
                        "REPLACE(REPLACE(REPLACE(nif, '.', ''), '-', ''), ' ', '') LIKE ?",
                        ['%'.$nifDigits.'%']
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
            'aprovado' => ['type' => 'success', 'text' => 'O seu pedido foi aceite! Entraremos em contacto consigo.'],
            'rejeitado' => ['type' => 'danger',  'text' => 'Lamentamos, o seu pedido foi rejeitado.'],
            default => ['type' => 'warning', 'text' => 'O seu pedido está em análise.'],
        };

        return view('site.check.index', compact('supplier', 'estado'));
    }
}

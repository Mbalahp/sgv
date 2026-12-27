<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ClientController extends Controller
{
    /** Lista os clientes mais recentes, limitando os resultados por página. */
    public function index()
    {
        $clients = Client::latest()->paginate(10);

        return view('admin.clients.list.index', compact('clients'));
    }

    /**
     * Gera um relatório PDF dos clientes ordenados pelo nome.
     * O HTML da view é convertido para A4 horizontal antes de ser descarregado.
     */
    public function report(): Response
    {
        $clients = Client::orderBy('name')->get();

        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('admin.clients.report.index', ['clients' => $clients])->render(), 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="relatorio-clientes.pdf"',
        ]);
    }

    /** Abre o formulário vazio de criação de cliente. */
    public function create()
    {
        return view('admin.clients.create.index');
    }

    /**
     * Cria um cliente apenas com nome, telefone e NIF enviados no pedido.
     * Os campos adicionais do request não são usados na gravação.
     */
    public function store(Request $request)
    {
        Client::create($request->only([
            'name',
            'phone',
            'nif',
        ]));

        return redirect()->route('clients.index')->with('success', 'Cliente criado com sucesso.');
    }

    /** Mostra os dados do cliente resolvido pela rota. */
    public function show(Client $client)
    {
        return view('admin.clients.details.index', compact('client'));
    }

    /** Abre o formulário já preenchido com os dados do cliente. */
    public function edit(Client $client)
    {
        return view('admin.clients.edit.index', compact('client'));
    }

    /** Actualiza nome, telefone e NIF sem aceitar campos adicionais do pedido. */
    public function update(Request $request, Client $client)
    {
        $client->update($request->only([
            'name',
            'phone',
            'nif',
        ]));

        return redirect()->route('clients.index')->with('success', 'Cliente atualizado com sucesso.');
    }

    /** Remove logicamente o cliente e regressa à listagem. */
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Cliente excluído com sucesso.');
    }
}

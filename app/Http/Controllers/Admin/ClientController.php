<?php

// Controller administrativo responsável pelas operações de clientes.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ClientController extends Controller
{
    // Lista clientes paginados para a tabela administrativa.
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::latest()->paginate(10);

        return view('admin.clients.list.index', compact('clients'));
    }

    // Gera o relatório em PDF.
    public function report(): Response
    {
        // Obtém os clientes por nome antes de gerar o relatório PDF.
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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Exibe o formulário vazio de criação.
        return view('admin.clients.create.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Cria o cliente apenas com os campos do formulário.
        Client::create($request->only([
            'name',
            'phone',
            'nif',
        ]));

        return redirect()->route('clients.index')->with('success', 'Cliente criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        // Usa o route model binding para exibir o cliente.
        return view('admin.clients.details.index', compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        // Envia o cliente existente para o formulário de edição.
        return view('admin.clients.edit.index', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        // Atualiza somente os campos aceitos pelo formulário.
        $client->update($request->only([
            'name',
            'phone',
            'nif',
        ]));

        return redirect()->route('clients.index')->with('success', 'Cliente atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        // Remove o cliente e redireciona com mensagem de sucesso.
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Cliente excluído com sucesso.');
    }
   
}

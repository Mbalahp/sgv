<?php

// Controller administrativo responsável pelas operações de pagamentos.

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PaymentController extends Controller
{
    // Lista os pagamentos mais recentes, incluindo a venda e o cliente associados.
    public function index(): View
    {
        $payments = Payment::query()->with(['sale.client'])->latest('paidAt')->latest('id')->paginate(15);

        return view('admin.payments.list.index', compact('payments'));
    }

    // Prepara o formulário de criação e mantém selecionada a venda recebida pela URL ou pelo formulário anterior.
    public function create(Request $request): View
    {
        $sales = Sale::query()
            ->with('client')
            ->latest('saleDate')
            ->get();

        return view('admin.payments.create.index', [
            'payment' => null,
            'selectedSaleId' => old('sale_id', $request->query('sale_id')),
            'sales' => $sales,
        ]);
    }

    // Valida os dados enviados e cria o pagamento associado à venda selecionada.
    public function store(Request $request): RedirectResponse
    {
        // Mantém apenas os campos aceitos pelo formulário antes da validação.
        $paymentData = $request->only(['sale_id', 'amount', 'method', 'paid_at', 'notes']);

        // Garante que a venda existe e que o valor, método e data do pagamento são válidos.
        Validator::make($paymentData, [
            'sale_id' => ['required', 'integer', 'exists:sales,id'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
            'method' => ['required', 'in:cash,card,bank_transfer,mobile_money'],
            'paid_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        // O campo paid_at do formulário é armazenado como paidAt no modelo.
        $payment = Payment::create([
            'sale_id' => $paymentData['sale_id'],
            'amount' => $paymentData['amount'],
            'method' => $paymentData['method'],
            'paidAt' => $paymentData['paid_at'],
            'notes' => $paymentData['notes'] ?? null,
        ]);

        return redirect()->route('payments.show', $payment)->with('success', 'Pagamento criado com sucesso.');
    }

    // Exibe um pagamento com os dados da venda e do cliente necessários à tela de detalhes.
    public function show(Payment $payment): View
    {
        $payment->load('sale.client');

        return view('admin.payments.details.index', compact('payment'));
    }

    // Carrega o pagamento e todas as vendas disponíveis para permitir trocar a venda associada.
    public function edit(Payment $payment): View
    {
        $payment->load('sale');
        $sales = Sale::query()
            ->with('client')
            ->latest('saleDate')
            ->get();

        return view('admin.payments.edit.index', [
            'payment' => $payment,
            'selectedSaleId' => old('sale_id', $payment->sale_id),
            'sales' => $sales,
        ]);
    }

    // Valida os novos dados e atualiza o pagamento existente.
    public function update(Request $request, Payment $payment): RedirectResponse
    {
        // Mantém apenas os campos aceitos pelo formulário antes da validação.
        $paymentData = $request->only(['sale_id', 'amount', 'method', 'paid_at', 'notes']);

        // Repete as mesmas regras de criação para impedir dados inválidos na edição.
        Validator::make($paymentData, [
            'sale_id' => ['required', 'integer', 'exists:sales,id'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
            'method' => ['required', 'in:cash,card,bank_transfer,mobile_money'],
            'paid_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        // Atualiza o pagamento usando o nome de coluna esperado pelo modelo.
        $payment->update([
            'sale_id' => $paymentData['sale_id'],
            'amount' => $paymentData['amount'],
            'method' => $paymentData['method'],
            'paidAt' => $paymentData['paid_at'],
            'notes' => $paymentData['notes'] ?? null,
        ]);

        return redirect()->route('payments.show', $payment)->with('success', 'Pagamento atualizado com sucesso.');
    }

    // Remove o pagamento e retorna à listagem com uma mensagem de confirmação.
    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Pagamento removido com sucesso.');
    }
}

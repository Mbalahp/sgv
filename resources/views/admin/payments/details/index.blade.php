{{-- View de detalhes do pagamento. --}}
@extends('layouts.admin.main')
@section('title', 'Detalhes do pagamento')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Pagamento #{{ $payment->id }}</h4>
                <h6>Detalhes do pagamento registado</h6>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('payments.edit', $payment) }}" class="btn btn-primary">Editar</a>
                <a href="{{ route('payments.index') }}" class="btn btn-light">Voltar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p><strong>Venda:</strong> <a href="{{ route('sales.show', $payment->sale) }}">#{{ $payment->sale_id }}</a></p>
                <p><strong>Cliente:</strong> {{ $payment->sale->client?->name ?? 'Venda sem cliente' }}</p>
                <p><strong>Data:</strong> {{ $payment->paidAt->format('d/m/Y H:i') }}</p>
                <p><strong>Método:</strong> {{ [
                    'cash' => 'Dinheiro',
                    'card' => 'Cartão',
                    'bank_transfer' => 'Transferência',
                    'mobile_money' => 'Dinheiro móvel',
                ][$payment->method] ?? $payment->method }}</p>
                <p><strong>Valor pago:</strong> {{ number_format((float) $payment->amount, 2, ',', '.') }}</p>
                <p class="mb-0"><strong>Observações:</strong> {{ $payment->notes ?: '—' }}</p>
            </div>
        </div>
    </div>
@endsection

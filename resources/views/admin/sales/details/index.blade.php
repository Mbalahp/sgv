@extends('layouts.main')
@section('title', 'Detalhes da venda')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Venda #{{ $sale->id }}</h4>
                <h6>Registada em {{ $sale->saleDate->format('d/m/Y') }}</h6>
            </div>
           
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Cliente</h6>
                        <p>{{ $sale->client?->name ?? 'Venda sem cliente' }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-1">Total: <strong>{{ number_format((float) $sale->total, 2, ',', '.') }}</strong></p>
                    </div>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table">
                        <thead class="thead-light">
                            <tr>
                                <th>Produto</th>
                                <th>Preço unitário</th>
                                <th>Quantidade</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->items as $item)
                                <tr>
                                    <td>{{ $item->productName }}</td>
                                    <td>{{ number_format((float) $item->unitPrice, 2, ',', '.') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format((float) $item->lineTotal, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h5>Pagamentos</h5>
                @if ($sale->payments->isEmpty())
                    <p class="text-muted">Ainda não foram registados pagamentos.</p>
                @else
                    <div class="table-responsive mb-4">
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Data</th>
                                    <th>Método</th>
                                    <th>Observações</th>
                                    <th class="text-end">Valor pago</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sale->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->paidAt->format('d/m/Y H:i') }}</td>
                                        <td>{{ [
                                            'cash' => 'Dinheiro',
                                            'card' => 'Cartão',
                                            'bank_transfer' => 'Transferência',
                                            'mobile_money' => 'Dinheiro móvel',
                                        ][$payment->method] ?? $payment->method }}</td>
                                        <td>{{ $payment->notes ?: '—' }}</td>
                                        <td class="text-end">{{ number_format((float) $payment->amount, 2, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

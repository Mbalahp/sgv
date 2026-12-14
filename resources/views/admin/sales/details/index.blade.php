{{-- View de detalhes da venda. --}}
@extends('layouts.admin.main')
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
                        <p>{{ $sale->client?->name ?? 'Consumidor final' }}</p>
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
                                <th>Subtotal</th>
                                <th>Total pago</th>
                                <th class="text-end">Troco</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->items as $item)
                                <tr>
                                    <td>{{ $item->productName }}</td>
                                    <td>{{ number_format((float) $item->unitPrice, 2, ',', '.') }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format((float) $item->lineTotal, 2, ',', '.') }}</td>
                                    <td>{{ number_format((float) $sale->amountPaid, 2, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format((float) $sale->changeAmount, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
      
    @endsection

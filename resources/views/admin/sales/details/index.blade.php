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
            <div class="page-btn import">
                <button type="button" class="btn btn-md btn-secondary" data-bs-toggle="modal"
                    data-bs-target="#print-receipt">Gerar fatura<i class="feather-arrow-right-circle icon-me-5"></i></button>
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
        <div class="modal fade modal-default" id="print-receipt" aria-labelledby="print-receipt">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="icon-head text-center">
                        </div>
                        <div class="text-center info text-center">
                            <h6></h6>
                            <p class="mb-0">{{ $sale->client?->name ?? 'Consumidor final' }}</p>
                        </div>
                        <div class="tax-invoice">
                            <h6 class="text-center">Tax Invoice</h6>
                            <div class="row">
                                <div class="col-sm-12 col-md-6">
                                    <div class="invoice-user-name"><span>Nome:
                                            {{ $sale->client?->name ?? 'Consumidor final' }}</span></div>
                                    <div class="invoice-user-name"><span>Fatura numero: </span>{{ $sale->id }}</div>
                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <div class="invoice-user-name"><span>Cliente: </span>#{{ $sale->id }}</div>
                                    <div class="invoice-user-name"><span>Data:
                                        </span>{{ $sale->saleDate->format('d/m/Y') }}</div>
                                </div>
                            </div>
                        </div>
                        <table class="table-borderless w-100 table-fit">
                            <tbody>
                                @foreach ($sale->items as $item)
                                    <tr>
                                        <td colspan="4">
                                            <table class="table-borderless w-100 table-fit">
                                                <tr>
                                                    <td class="fw-bold">Produto :</td>
                                                    <td class="text-end">{{ $item->productName }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Sub unitário :</td>
                                                    <td class="text-end">
                                                        {{ number_format((float) $item->unitPrice, 2, ',', '.') }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Preço Total :</td>
                                                    <td class="text-end">{{ $item->quantity }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Quantidade :</td>
                                                    <td class="text-end">
                                                        {{ number_format((float) $item->lineTotal, 2, ',', '.') }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Total pago:</td>
                                                    <td class="text-end">{{ number_format((float) $sale->amountPaid, 2, ',',
                                                        '.') }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold"> Troco :</td>
                                                    <td class="text-end">
                                                        {{ number_format((float) $sale->changeAmount, 2, ',', '.') }}</td>
                                                </tr>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="text-center invoice-bar">
                            <!--
                                <p class="text-dark fw-bold">Venda</p>
                            
                                            <a href="javascript:void(0);" class="btn btn-md btn-primary">Print Receipt</a>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

{{-- View de detalhes da venda. --}}
@extends('layouts.admin.main')
@section('title', 'Detalhes da venda — #' . $sale->id)
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Detalhes da venda</h4>
                </div>
            </div>
            <ul class="table-top-head">
                <div class="page-btn import">
                    <button type="button" class="btn btn-primary color" data-bs-toggle="modal"
                        data-bs-target="#print-receipt">
                        <i data-feather="file-text" class="me-2"></i>Gerar fatura
                    </button>
                </div>
            </ul>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row justify-content-between align-items-center border-bottom mb-3 row-gap-4">
                    <div class="col-md-6">
                        <div class="mb-2 invoice-logo"></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end mb-3">
                            <h5 class="text-gray mb-1">Venda <span class="text-primary">#{{ $sale->id }}</span></h5>
                            <p class="mb-1 fw-medium">Data da venda:
                                <span class="text-dark">{{ $sale->saleDate?->format('d/m/Y') ?? 'N/A' }}</span>
                            </p>
                            <p class="mb-1 fw-medium">Registada em:
                                <span class="text-dark">{{ $sale->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom mb-3">
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Cliente</p>
                        <div>
                            <h4 class="mb-1">{{ $sale->client?->name ?? 'Consumidor final' }}</h4>
                            <p class="mb-1">Email: <span class="text-dark">{{ $sale->client?->email ?: 'N/A' }}</span></p>
                            <p class="mb-1">Telefone: <span class="text-dark">{{ $sale->client?->phone ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Pagamento</p>
                        <div>
                            <p class="mb-1">Total pago:
                                <span class="text-dark">{{ number_format((float) $sale->amountPaid, 2, ',', '.') }} Kz</span>
                            </p>
                            <p class="mb-1">Troco:
                                <span class="text-dark">{{ number_format((float) $sale->changeAmount, 2, ',', '.') }} Kz</span>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <p class="text-dark mb-2 fw-semibold">Itens</p>
                        <div>
                            <p class="mb-1">Linhas: <span class="text-dark">{{ $sale->items->count() }}</span></p>
                            <p class="mb-1">Unidades: <span class="text-dark">{{ $sale->items->sum('quantity') }}</span></p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="fw-medium">Produtos vendidos</p>
                    <div class="table-responsive mb-3">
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
                                        <td>{{ number_format((float) $item->unitPrice, 2, ',', '.') }} Kz</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="text-end">{{ number_format((float) $item->lineTotal, 2, ',', '.') }} Kz</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <p class="fw-medium">Totais da venda</p>
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><h6>Total</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">
                                        {{ number_format((float) $sale->total, 2, ',', '.') }} Kz
                                    </td>
                                </tr>
                                <tr>
                                    <td><h6>Total pago</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">
                                        {{ number_format((float) $sale->amountPaid, 2, ',', '.') }} Kz
                                    </td>
                                </tr>
                                <tr>
                                    <td><h6>Troco</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">
                                        {{ number_format((float) $sale->changeAmount, 2, ',', '.') }} Kz
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal da fatura --}}
        <div class="modal fade modal-default" id="print-receipt" tabindex="-1" aria-labelledby="print-receipt-label"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="text-center info">
                            <h6 id="print-receipt-label">{{ $sale->client?->name ?? 'Consumidor final' }}</h6>
                        </div>

                        <div class="tax-invoice">
                            <h6 class="text-center">Fatura</h6>
                            <div class="row">
                                <div class="col-sm-12 col-md-6">
                                    <div class="invoice-user-name"><span>Fatura número: </span>{{ $sale->id }}</div>
                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <div class="invoice-user-name"><span>Cliente: </span>{{ $sale->client?->name ?? 'Consumidor final' }}</div>
                                    <div class="invoice-user-name"><span>Data: </span>{{ $sale->saleDate?->format('d/m/Y') }}</div>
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
                                                    <td class="fw-bold">Preço unitário :</td>
                                                    <td class="text-end">{{ number_format((float) $item->unitPrice, 2, ',', '.') }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Quantidade :</td>
                                                    <td class="text-end">{{ $item->quantity }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Subtotal :</td>
                                                    <td class="text-end">{{ number_format((float) $item->lineTotal, 2, ',', '.') }}</td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4">
                                        <table class="table-borderless w-100 table-fit">
                                            <tr>
                                                <td class="fw-bold">Total :</td>
                                                <td class="text-end">{{ number_format((float) $sale->total, 2, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Total pago :</td>
                                                <td class="text-end">{{ number_format((float) $sale->amountPaid, 2, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Troco :</td>
                                                <td class="text-end">{{ number_format((float) $sale->changeAmount, 2, ',', '.') }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
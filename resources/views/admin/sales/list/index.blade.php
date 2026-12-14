{{-- View de listagem das vendas. --}}
@extends('layouts.admin.main')
@section('title', 'Vendas')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Vendas</h4>
                <h6>Listagem de vendas registadas</h6>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="page-btn">
                    <a href="{{ route('sales.create') }}" class="btn btn-primary">
                        <i class="ti ti-circle-plus me-1"></i>Nova venda
                    </a>
                </div>
                <div class="page-btn import">
                    <a href="{{ route('sales.report') }}" class="btn btn-primary color"><i data-feather="download"
                            class="me-2"></i>Gerar relatorio</a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <div class="search-set">
                    <div class="search-input">
                        <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="thead-light">
                            <tr>
                                <th>Venda</th>
                                <th>Data</th>
                                <th>Cliente</th>
                                <th>Total</th>
                                <th>Pago</th>
                                <th>Troco</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sales as $sale)
                                <tr>
                                    <td>#{{ $sale->id }}</td>
                                    <td>{{ $sale->saleDate->format('d/m/Y') }}</td>
                                    <td>{{ $sale->client?->name ?? 'Venda sem cliente' }}</td>
                                    <td>{{ number_format((float) $sale->total, 2, ',', '.') }}</td>
                                    <td>{{ number_format((float) $sale->amountPaid, 2, ',', '.') }}</td>
                                    <td>{{ number_format((float) $sale->changeAmount, 2, ',', '.') }}</td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            {{-- Metodo para mostrar venda --}}
                                            <a class="me-2 edit-icon p-2" href="{{ route('sales.show', $sale) }}">
                                                <i data-feather="eye" class="feather-eye"></i>
                                            </a>
                                            {{-- Metodo para editar venda --}}
                                            <a class="me-2 p-2" href="{{ route('sales.edit', $sale) }}">
                                                <i data-feather="edit" class="feather-edit"></i>
                                            </a>
                                            {{-- Metodo para apagar venda --}}
                                            <a class="confirm-text p-2" href="javascript:void(0);"
                                                onclick="if(confirm('Remover esta venda? O stock será reposto.')) { document.getElementById('delete-form-{{ $sale->id }}').submit(); }"
                                                aria-label="Remover venda #{{ $sale->id }}">
                                                <i data-feather="trash-2" class="feather-trash-2"></i>
                                            </a>
                                            <form id="delete-form-{{ $sale->id }}"
                                                action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                            <td colspan="4">
									<table class="table-borderless w-100 table-fit">
										<tr>
											<td class="fw-bold">Sub Total :</td>
											<td class="text-end">$700.00</td>
										</tr>
										<tr>
											<td class="fw-bold">Discount :</td>
											<td class="text-end">-$50.00</td>
										</tr>
										<tr>
											<td class="fw-bold">Shipping :</td>
											<td class="text-end">0.00</td>
										</tr>
										<tr>
											<td class="fw-bold">Tax (5%) :</td>
											<td class="text-end">$5.00</td>
										</tr>
										<tr>
											<td class="fw-bold">Total Bill :</td>
											<td class="text-end">$655.00</td>
										</tr>
										<tr>
											<td class="fw-bold">Due :</td>
											<td class="text-end">$0.00</td>
										</tr>
										<tr>
											<td class="fw-bold">Total Payable :</td>
											<td class="text-end">$655.00</td>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Ainda não existem vendas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $sales->links() }}</div>
        </div>
    </div>
@endsection

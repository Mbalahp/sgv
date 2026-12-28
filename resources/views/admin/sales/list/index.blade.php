{{-- View de listagem das vendas. --}}
@extends('layouts.admin.main')
@section('title', 'Vendas')
@section('content')
    <div class="content">
        {{-- O cabeçalho expõe apenas operações de venda para as quais o utilizador tem permissão. --}}
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Vendas</h4>
                <h6>Listagem de vendas registadas</h6>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if (auth()->user()->hasPermission('sales.create'))
                    <div class="page-btn">
                        <a href="{{ route('sales.create') }}" class="btn btn-primary">
                            <i class="ti ti-circle-plus me-1"></i>Nova venda
                        </a>
                    </div>
                @endif
                @if (auth()->user()->hasPermission('sales.report'))
                    <div class="page-btn import">
                        <a href="{{ route('sales.report') }}" class="btn btn-primary color"><i data-feather="download"
                                class="me-2"></i>Gerar relatorio</a>
                    </div>
                @endif
            </div>
        </div>
        {{-- A pesquisa é inserida pelo script comum quando o cartão inclui .search-input. --}}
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
                                <th>Funcionário</th>
                                <th>Cliente</th>
                                <th>Data</th>
                                <th>Total</th>
                                <th>Pago</th>
                                <th>Troco</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- A lista é paginada e cada linha contém o snapshot do funcionário registado na venda. --}}
                            @forelse ($sales as $sale)
                                <tr>
                                    <td>#{{ $sale->id }}</td>
                                    {{-- Prefere o código histórico; usa a relação só para vendas antigas sem snapshot. --}}
                                    <td>{{ $sale->employee_code ?? $sale->employee?->code ?? '—' }}</td>
                                    <td>{{ $sale->client?->name ?? 'Consumidor final' }}</td>
                                    <td>{{ $sale->saleDate->format('d/m/Y') }}</td>
                                    <td>{{ number_format((float) $sale->total, 2, ',', '.') }} Kz</td>
                                    <td>{{ number_format((float) $sale->amountPaid, 2, ',', '.') }} Kz</td>
                                    <td>{{ number_format((float) $sale->changeAmount, 2, ',', '.') }} Kz</td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            {{-- Ações são escondidas pela interface e autorizadas novamente nas rotas. --}}
                                            @if (auth()->user()->hasPermission('sales.view'))
                                                <a class="me-2 edit-icon p-2" href="{{ route('sales.show', $sale) }}">
                                                    <i data-feather="eye" class="feather-eye"></i>
                                                </a>
                                            @endif
                                            @if (auth()->user()->hasPermission('sales.update'))
                                                <a class="me-2 p-2" href="{{ route('sales.edit', $sale) }}">
                                                    <i data-feather="edit" class="feather-edit"></i>
                                                </a>
                                            @endif
                                            @if (auth()->user()->hasPermission('sales.delete'))
                                                {{-- O link pede confirmação; o formulário oculto envia DELETE com CSRF. --}}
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
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                {{-- Estado vazio apresentado quando não há vendas nesta página/conjunto filtrado. --}}
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Ainda não existem vendas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Navega pelo histórico sem carregar todas as vendas numa só página. --}}
            <div class="card-footer">{{ $sales->links() }}</div>
        </div>
    </div>
@endsection

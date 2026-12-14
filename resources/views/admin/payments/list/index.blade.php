{{-- View de listagem dos pagamentos. --}}
@extends('layouts.admin.main')
@section('title', 'Pagamentos')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Pagamentos</h4>
                <h6>Pagamentos registados nas vendas</h6>
            </div>
            <a href="{{ route('payments.create') }}" class="btn btn-primary">
                <i class="ti ti-circle-plus me-1"></i>Novo pagamento
            </a>
        </div>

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
                                <th>Pagamento</th>
                                <th>Data</th>
                                <th>Venda</th>
                                <th>Cliente</th>
                                <th>Método</th>
                                <th class="text-end">Valor pago</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $payment)
                                <tr>
                                    <td>#{{ $payment->id }}</td>
                                    <td>{{ $payment->paidAt->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('sales.show', $payment->sale) }}">#{{ $payment->sale_id }}</a>
                                    </td>
                                    <td>{{ $payment->sale->client?->name ?? 'Venda sem cliente' }}</td>
                                    <td>{{ [
                                        'cash' => 'Dinheiro',
                                        'card' => 'Cartão',
                                        'bank_transfer' => 'Transferência',
                                        'mobile_money' => 'Dinheiro móvel',
                                    ][$payment->method] ?? $payment->method }}
                                    </td>
                                    <td class="text-end">{{ number_format((float) $payment->amount, 2, ',', '.') }}</td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            <a class="me-2 edit-icon p-2" href="{{ route('payments.show', $payment) }}">
                                                <i data-feather="eye" class="feather-eye"></i>
                                            </a>
                                            <a class="me-2 p-2" href="{{ route('payments.edit', $payment) }}">
                                                <i data-feather="edit" class="feather-edit"></i>
                                            </a>
                                            <a class="confirm-text p-2" href="javascript:void(0);"
                                                onclick="if(confirm('Remover este pagamento?')) { document.getElementById('delete-form-{{ $payment->id }}').submit(); }"
                                                aria-label="Remover pagamento #{{ $payment->id }}">
                                                <i data-feather="trash-2" class="feather-trash-2"></i>
                                            </a>
                                            <form id="delete-form-{{ $payment->id }}"
                                                action="{{ route('payments.destroy', $payment) }}" method="POST"
                                                class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Ainda não existem pagamentos registados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $payments->links() }}</div>
        </div>
    </div>
@endsection

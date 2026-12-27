@extends('layouts.admin.main')
@section('title', 'Encomendas online')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Encomendas online</h4>
                <h6>Pedidos recebidos pela loja online</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="thead-light">
                            <tr>
                                <th>Referência</th>
                                <th>Cliente</th>
                                <th>Telefone</th>
                                <th>Recepção</th>
                                <th>Total</th>
                                <th>Pagamento</th>
                                <th>Estado</th>
                                <th>Data</th>
                                <th>Acção</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>{{ $order->reference }}</td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td>{{ $order->phone }}</td>
                                    <td>{{ $order->delivery_type === 'delivery' ? 'Entrega' : 'Levantamento' }}</td>
                                    <td>{{ number_format((float) $order->total, 2, ',', '.') }} Kz</td>
                                    <td>
                                        <span class="d-block">{{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}</span>
                                        <small class="{{ $order->payment_status === 'paid' ? 'text-success' : 'text-muted' }}">
                                            {{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] ?? $order->payment_status }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $order->status === 'pending' ? 'bg-warning' : ($order->status === 'confirmed' ? 'bg-success' : 'bg-danger') }}">
                                            {{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at?->timezone('Africa/Luanda')->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" href="{{ route('orders.show', $order) }}">Ver encomenda</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Ainda não existem encomendas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">{{ $orders->links() }}</div>
        </div>
    </div>
@endsection

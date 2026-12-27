@extends('layouts.admin.main')
@section('title', 'Encomenda ' . $order->reference)
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Encomenda {{ $order->reference }}</h4>
                <h6>Recebida em {{ $order->created_at?->timezone('Africa/Luanda')->format('d/m/Y H:i') }}</h6>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Dados do cliente</h5>
                        <p class="mb-1">{{ $order->customer_name }}</p>
                        <p class="mb-1">{{ $order->phone }}</p>
                        <p class="mb-1">
                            {{ $order->delivery_type === 'delivery' ? 'Entrega ao endereço:' : 'Levantamento na loja' }}
                        </p>
                        @if ($order->address)
                            <p>{{ $order->address }}</p>
                        @endif
                        @if ($order->notes)
                            <p><strong>Observações:</strong> {{ $order->notes }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h5>Estado da encomenda</h5>
                        <p>{{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</p>
                        <p>
                            <strong>Pagamento:</strong>
                            {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}
                        </p>
                        <p>
                            <strong>Estado do pagamento:</strong>
                            {{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] ?? $order->payment_status }}
                        </p>
                        @if ($order->status !== 'cancelled')
                            <form action="{{ route('orders.update', $order) }}" method="POST" class="d-flex flex-wrap gap-2">
                                @csrf
                                @method('PATCH')
                                @if ($order->status === 'pending')
                                    <button class="btn btn-success" name="status" value="confirmed" type="submit">
                                        Confirmar encomenda
                                    </button>
                                @endif
                                <button class="btn btn-danger" name="status" value="cancelled" type="submit"
                                    onclick="return confirm('Cancelar a encomenda e repor o stock?')">
                                    Cancelar encomenda
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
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
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->productName }}</td>
                                    <td>{{ number_format((float) $item->unitPrice, 2, ',', '.') }} Kz</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format((float) $item->lineTotal, 2, ',', '.') }} Kz</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end">{{ number_format((float) $order->total, 2, ',', '.') }} Kz</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Voltar às encomendas</a>
            </div>
        </div>
    </div>
@endsection

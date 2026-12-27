@extends('layouts.site.main')
@section('title', 'Encomenda recebida')
@section('content')
    <div class="wrap">
        <div class="page-head">
            <h1>Encomenda recebida</h1>
            <p>A loja irá contactar-lhe para dar seguimento à encomenda.</p>
        </div>

        <div class="cart-layout">
            <section class="panel">
                <h2 class="panel-title">Encomenda {{ $order->reference }}</h2>
                <p><strong>Estado:</strong> {{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}</p>
                <p><strong>Pagamento:</strong>
                    {{ \App\Models\Order::PAYMENT_METHODS[$order->payment_method] ?? $order->payment_method }}
                </p>
                <p><strong>Estado do pagamento:</strong>
                    {{ \App\Models\Order::PAYMENT_STATUSES[$order->payment_status] ?? $order->payment_status }}
                </p>
                <p><strong>Cliente:</strong> {{ $order->customer_name }}</p>
                <p><strong>Telefone:</strong> {{ $order->phone }}</p>
                <p><strong>Recepção:</strong>
                    {{ $order->delivery_type === 'delivery' ? 'Entrega' : 'Levantamento na loja' }}
                </p>
                @if ($order->address)
                    <p><strong>Endereço:</strong> {{ $order->address }}</p>
                @endif

                <div class="cart-table-wrap mt-4">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->productName }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format((float) $item->lineTotal, 2, ',', '.') }} Kz</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <aside class="panel summary-card">
                <h2 class="side-title">Total da encomenda</h2>
                <p class="sum-total">{{ number_format((float) $order->total, 2, ',', '.') }} Kz</p>
                <a class="btn-bz btn-gold btn-block" href="{{ route('home') }}#produtos">Voltar à loja</a>
            </aside>
        </div>
    </div>
@endsection

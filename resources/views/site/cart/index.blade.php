@extends('layouts.site.main')
@section('title', 'Carrinho e encomenda')
@section('content')
    <div class="wrap">
        <nav class="breadcrumb-bz" aria-label="Navegação">
            <span class="cur">Carrinho</span>
        </nav>
        <div class="page-head">
            <h1>O seu carrinho</h1>
            <p>Confirme os produtos e deixe os seus contactos para enviar a encomenda.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('cart_warning'))
            <div class="alert alert-warning" role="alert">{{ session('cart_warning') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($items === [])
            <div class="panel cart-empty">
                <h2 class="panel-title">O carrinho está vazio</h2>
                <p>Escolha produtos da loja para iniciar uma encomenda.</p>
                <a class="btn-bz btn-gold" href="{{ route('home') }}#produtos">Ver produtos</a>
            </div>
        @else
            <div class="cart-layout">
                <section aria-label="Produtos no carrinho">
                    <div class="cart-table-wrap">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço</th>
                                    <th>Quantidade</th>
                                    <th>Subtotal</th>
                                    <th>Acção</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td data-label="Produto">
                                            <div class="ct-prod">
                                                @if ($item['product']->imagePath)
                                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item['product']->imagePath) }}"
                                                        alt="">
                                                @endif
                                                <span>{{ $item['product']->name }}</span>
                                            </div>
                                        </td>
                                        <td data-label="Preço">
                                            {{ number_format((float) $item['product']->sellingPrice, 2, ',', '.') }} Kz
                                        </td>
                                        <td data-label="Quantidade">
                                            <form action="{{ route('cart.update', $item['product']) }}" method="POST"
                                                class="d-flex justify-content-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" min="1"
                                                    max="{{ $item['product']->quantity }}" value="{{ $item['quantity'] }}"
                                                    aria-label="Quantidade de {{ $item['product']->name }}"
                                                    class="form-control" style="max-width: 90px;">
                                                <button class="btn-bz btn-sm" type="submit">Actualizar</button>
                                            </form>
                                            <small class="d-block text-muted mt-1">
                                                Stock: {{ $item['product']->quantity }}
                                            </small>
                                        </td>
                                        <td data-label="Subtotal">
                                            {{ number_format((float) $item['lineTotal'], 2, ',', '.') }} Kz
                                        </td>
                                        <td data-label="Acção">
                                            <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="ct-remove" type="submit"
                                                    aria-label="Remover {{ $item['product']->name }}">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <a class="btn-bz btn-ghost mt-3" href="{{ route('home') }}#produtos">Continuar a comprar</a>
                </section>

                <aside class="cart-side" aria-label="Finalizar encomenda">
                    <div class="panel summary-card">
                        <h2 class="side-title">Resumo</h2>
                        <div class="sum-row">
                            <span>Total da encomenda</span>
                            <b>{{ number_format((float) $total, 2, ',', '.') }} Kz</b>
                        </div>
                        <p class="small text-muted">Escolha como pretende pagar esta encomenda.</p>

                        <form action="{{ route('orders.place') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="customer_name" class="form-label">Nome completo</label>
                                <input id="customer_name" name="customer_name" class="form-control"
                                    value="{{ old('customer_name') }}" maxlength="255" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Telefone</label>
                                <input id="phone" name="phone" type="tel" class="form-control"
                                    value="{{ old('phone') }}" placeholder="+244 9xx xxx xxx" minlength="9"
                                    maxlength="30" required>
                            </div>
                            <div class="mb-3">
                                <label for="delivery_type" class="form-label">Recepção</label>
                                <select id="delivery_type" name="delivery_type" class="form-select" required>
                                    <option value="delivery" @selected(old('delivery_type', 'delivery') === 'delivery')>Entrega</option>
                                    <option value="pickup" @selected(old('delivery_type') === 'pickup')>Levantamento na loja</option>
                                </select>
                            </div>
                            <div class="mb-3" id="delivery-address">
                                <label for="address" class="form-label">Endereço de entrega</label>
                                <textarea id="address" name="address" class="form-control" rows="2"
                                    maxlength="1000">{{ old('address') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="notes" class="form-label">Observações (opcional)</label>
                                <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="1000">{{ old('notes') }}</textarea>
                            </div>
                            <fieldset class="mb-3">
                                <legend class="form-label">Forma de pagamento</legend>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment-cash"
                                        value="cash" @checked(old('payment_method', 'cash') === 'cash')>
                                    <label class="form-check-label" for="payment-cash">
                                        Pagamento na entrega ou levantamento
                                    </label>
                                </div>
                                @if (config('payment.online_enabled'))
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payment-online"
                                            value="online" @checked(old('payment_method') === 'online')>
                                        <label class="form-check-label" for="payment-online">
                                            Pagamento online
                                            @if (config('payment.provider_name'))
                                                - {{ config('payment.provider_name') }}
                                            @endif
                                        </label>
                                    </div>
                                @else
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payment-online"
                                            value="online" disabled>
                                        <label class="form-check-label text-muted" for="payment-online">
                                            Pagamento online (indisponível até configurar o provedor)
                                        </label>
                                    </div>
                                @endif
                                @error('payment_method')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </fieldset>
                            <button class="btn-bz btn-gold btn-block" type="submit">Enviar encomenda</button>
                        </form>
                    </div>
                </aside>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Guardam-se os elementos do formulário que controlam a entrega.
            const deliveryType = document.getElementById('delivery_type');
            const addressWrap = document.getElementById('delivery-address');
            const address = document.getElementById('address');

            // O processo para quando esta página não tiver os campos de endereço.
            if (!deliveryType || !addressWrap || !address) {
                return;
            }

            // O endereço só é obrigatório quando a opção de entrega estiver selecionada.
            function updateAddress() {
                const requiresAddress = deliveryType.value === 'delivery';
                addressWrap.hidden = !requiresAddress;
                address.required = requiresAddress;
            }

            deliveryType.addEventListener('change', updateAddress);
            updateAddress();
        });
    </script>
@endsection

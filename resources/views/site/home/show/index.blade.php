@extends('layouts.site.main')
@section('title', $product->name)
@section('content')
    <div class="wrap">
        <nav class="breadcrumb-bz" aria-label="Navegação estrutural">
            <a href="{{ route('home') }}">Loja</a>
            <span aria-hidden="true">›</span>
            <a href="{{ route('home') }}#produtos">{{ $product->category?->name ?? 'Produtos' }}</a>
            <span aria-hidden="true">›</span>
            <span class="cur">{{ $product->name }}</span>
        </nav>

        <section class="pdp-grid" aria-label="Detalhes do produto">
            <div class="pdp-gallery">
                <div class="gallery-main">
                    @if ($product->imagePath)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->imagePath) }}"
                            alt="{{ $product->name }}">
                    @else
                        <span class="pbadge">Sem imagem</span>
                    @endif
                </div>
            </div>

            <div class="pdp-info">
                <span class="pdp-cat">
                    {{ $product->category?->name ?? 'Produto' }}
                    @if ($product->subcategory)
                        · {{ $product->subcategory->name }}
                    @endif
                </span>
                <h1>{{ $product->name }}</h1>

                <div class="pdp-meta">
                    @if ($product->code)
                        <span class="sku">Código: {{ $product->code }}</span>
                    @endif
                    @if ($product->barcode)
                        <span class="sku">Código de barras: {{ $product->barcode }}</span>
                    @endif
                    <span class="instock">
                        {{ $product->quantity > 0 ? 'Disponível' : 'Esgotado' }}
                    </span>
                </div>

                <div class="pdp-price">
                    <span class="now">{{ number_format((float) $product->sellingPrice, 2, ',', '.') }} Kz</span>
                </div>

                <div class="pdp-lead">
                    @if ($product->brand)
                        <p>Marca: {{ $product->brand }}</p>
                    @endif
                    <p>Stock: {{ rtrim(rtrim(number_format((float) $product->quantity, 3, ',', '.'), '0'), ',') }}
                        {{ $product->unit }}</p>
                </div>

                @if ($product->quantity > 0)
                    <form class="buy-row" action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <label class="visually-hidden" for="quantity">Quantidade</label>
                        <input
                            class="form-control"
                            id="quantity"
                            name="quantity"
                            type="number"
                            value="1"
                            min="1"
                            max="{{ (int) $product->quantity }}"
                            required>
                        <button class="btn-bz" type="submit">Adicionar ao carrinho</button>
                    </form>
                @else
                    <button class="btn-bz" type="button" disabled>Indisponível</button>
                @endif
            </div>
        </section>
    </div>
@endsection

{{-- View de criação de venda. --}}
@extends('layouts.admin.main')
@section('title', 'Nova venda')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Nova venda</h4>
                <h6>Registe o produto, a quantidade e o pagamento</h6>
            </div>
        </div>

        <form id="sale-form" action="{{ route('sales.store') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <div class="row align-items-end g-3 mb-2">
                            <div class="row align-items-end g-3 mb-2">
                                <div class="col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label for="client_id" class="form-label">Cliente</label>
                                        {{-- Selecionar um cliente. --}}
                                        <select id="client_id" name="client_id" class="form-select">
                                            <option value="">Selecione um cliente</option>
                                            <option value="" {{ old('client_id') === '' ? 'selected' : '' }}>
                                                Consumidor final</option>
                                            @foreach ($clients ?? [] as $client)
                                                <option value="{{ $client->id }}"
                                                    {{ (string) old('client_id') === (string) $client->id ? 'selected' : '' }}>
                                                    {{ $client->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="product_name" class="form-label">Produto</label>
                                <input id="product_name" type="text" class="form-control" list="products-list"
                                    placeholder="Escreva ou selecione um produto" autocomplete="off"
                                    value="{{ $products->firstWhere('id', old('product_id'))?->name }}" required>
                                <datalist id="products-list">
                                    @foreach ($products as $product)
                                        <option value="{{ $product->name }}" data-id="{{ $product->id }}"
                                            data-price="{{ $product->sellingPrice }}" data-stock="{{ $product->quantity }}">
                                        </option>
                                    @endforeach
                                </datalist>
                                {{-- É este campo que vai para o controller --}}
                                <input type="hidden" id="product_id" name="product_id" value="{{ old('product_id') }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="price" class="form-label">Preço</label>
                                <input id="price" type="text" class="form-control" value="0,00" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="quantity" class="form-label">Quantidade</label>
                                <input id="quantity" name="quantity" type="number" class="form-control" min="1"
                                    value="{{ old('quantity', 1) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="total" class="form-label">Total a pagar</label>
                                <input id="total" type="text" class="form-control fw-bold" value="0,00" readonly>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="paid" class="form-label">Valor pago</label>
                                <input id="paid" name="amount_paid" type="number" class="form-control" step="0.01"
                                    min="0" value="{{ old('amount_paid') }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="change" class="form-label">Troco</label>
                                <input id="change" type="text" class="form-control fw-bold" value="0,00" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="d-flex align-items-center justify-content-end mb-4">
                            <div class="page-btn">
                                <button type="submit" class="btn btn-primary">Registar venda</button>
                            </div>
                        </div>
                    </div>
                </div>
        </form>
    </div>

@endsection

{{-- View de criação de venda. --}}
@extends('layouts.admin.main')
@section('title', 'Nova venda')

@push('styles')
    <style>
        .client-search-box {
            display: none;
        }

        .client-search-toggle:checked~.client-search-box {
            display: block;
        }
    </style>
@endpush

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
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        {{-- Input de pesqusia dos clientes--}}
                        <div class="row align-items-end g-3 mb-2">
                            <div class="col-md-10">
                                <label for="client_type" class="form-label">Cliente</label>
                                <select name="client_type" id="client_type" class="form-select">
                                    <option value="final" {{ old('client_type', 'final') === 'final' ? 'selected' : '' }}>
                                        Consumidor Final
                                    </option>
                                    <option value="registered" {{ old('client_type') === 'registered' ? 'selected' : '' }}>
                                        Cliente Registado
                                    </option>
                                </select>
                                <input type="hidden"name="client_id" id="client_id"
                                    value="{{ old('client_id', $consumidorFinalId ?? '') }}">
                            </div>

                            <div class="col-md-auto">
                                <label for="btn-toggle-client-search" class="form-label d-block">&nbsp;</label>
                                <button type="button" name="toggle_client_search" id="btn-toggle-client-search"
                                    class="btn btn-outline-secondary text-nowrap"
                                    onclick="const box = document.getElementById('registered_client_box'); box.classList.toggle('d-none'); const inp = document.getElementById('client_search'); if (!box.classList.contains('d-none') && inp) inp.focus();">
                                    Pesquisar cliente
                                </button>
                            </div>
                        </div>

                        {{-- Barra de pesquisa--}}
                        <div class="row g-3 mb-3 d-none" id="registered_client_box">
                            <div class="col-md-12">
                                <label for="client_search" class="form-label">Pesquisar cliente</label>
                                <input type="text"name="client_search" id="client_search"
                                    value="{{ old('client_search') }}" class="form-control"
                                    placeholder="Digite o NIF, contacto ou nome do cliente..." autocomplete="off">
                                <small class="form-text text-muted">Digite o NIF, contacto ou nome do cliente
                                    registado.</small>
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

                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Registar venda</button>
                </div>
            </div>
        </form>
    </div>
@endsection

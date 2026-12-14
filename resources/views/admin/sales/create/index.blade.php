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

        <form action="{{ route('sales.store') }}" method="POST">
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
                        <div class="col-md-6 mb-3">
                            <label for="client_id" class="form-label">Cliente</label>
                            <select id="client_id" name="client_id" class="form-select">
                                <option value="">Consumidor Final</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                                        {{ $client->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="sale_date" class="form-label">Data da venda</label>
                            <input id="sale_date" name="sale_date" type="date" class="form-control"
                                value="{{ old('sale_date', now()->toDateString()) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="product_name" class="form-label">Produto</label>
                            <input id="product_name" type="text" class="form-control" list="products-list"
                                placeholder="Escreva ou selecione um produto" autocomplete="off"
                                value="{{ $products->firstWhere('id', old('product_id'))?->name }}" required>
                            <datalist id="products-list">
                                @foreach ($products as $product)
                                    <option value="{{ $product->name }}" data-id="{{ $product->id }}"
                                        data-price="{{ $product->sellingPrice }}"
                                        data-stock="{{ $product->quantity }}">
                                    </option>
                                @endforeach
                            </datalist>
                            {{-- É este campo que vai para o controller --}}
                            <input type="hidden" id="product_id" name="product_id" value="{{ old('product_id') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="price" class="form-label">Preço</label>
                            <input id="price" type="text" class="form-control" readonly>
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

                    <div class="row">
                       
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
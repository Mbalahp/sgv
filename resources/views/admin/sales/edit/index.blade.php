{{-- View de edição da venda. --}}
@extends('layouts.admin.main')
@section('title', 'Editar venda')
@section('content')
    @php
        $item = $sale->items->first();
        $selectedId = old('product_id', $item?->product_id);
        $selectedProduct = $products->firstWhere('id', $selectedId);
    @endphp

    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar venda Nº {{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</h4>
                <h6>Altere os dados da venda</h6>
            </div>
        </div>

        <form action="{{ route('sales.update', $sale) }}" method="POST">
            @csrf
            @method('PUT')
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
                                <option value="">Venda sem cliente</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" @selected(old('client_id', $sale->client_id) == $client->id)>
                                        {{ $client->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="sale_date" class="form-label">Data da venda</label>
                            <input id="sale_date" name="sale_date" type="date" class="form-control"
                                value="{{ old('sale_date', $sale->saleDate?->format('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="product_name" class="form-label">Produto</label>
                            <input id="product_name" type="text" class="form-control" list="products-list"
                                placeholder="Escreva ou selecione um produto" autocomplete="off"
                                value="{{ $selectedProduct?->name ?? $item?->productName }}" required>
                            <datalist id="products-list">
                                @foreach ($products as $product)
                                    {{-- O stock inclui a quantidade que esta venda já tinha reservado. --}}
                                    <option value="{{ $product->name }}" data-id="{{ $product->id }}"
                                        data-price="{{ $product->sellingPrice }}"
                                        data-stock="{{ $product->quantity + ($item && (int) $item->product_id === (int) $product->id ? $item->quantity : 0) }}">
                                    </option>
                                @endforeach
                            </datalist>
                            {{-- É este campo que vai para o controller --}}
                            <input type="hidden" id="product_id" name="product_id" value="{{ $selectedId }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="price" class="form-label">Preço</label>
                            <input id="price" type="text" class="form-control" readonly>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="quantity" class="form-label">Quantidade</label>
                            <input id="quantity" name="quantity" type="number" class="form-control" min="1"
                                value="{{ old('quantity', $item?->quantity ?? 1) }}" required>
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
                                min="0" value="{{ old('amount_paid', $sale->amountPaid) }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="change" class="form-label">Troco</label>
                            <input id="change" type="text" class="form-control fw-bold" value="0,00" readonly>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="notes" class="form-label">Observações</label>
                            <textarea id="notes" name="notes" class="form-control" rows="2">{{ old('notes', $sale->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('sales.show', $sale) }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                </div>
            </div>
        </form>
    </div>

    
@endsection
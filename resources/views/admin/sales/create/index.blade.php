@extends('layouts.main')
@section('title', 'Nova venda')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Nova venda</h4>
                <h6>Registe os produtos e quantidades vendidos</h6>
                <form action="{{ $sale ? route('sales.update', $sale) : route('sales.store') }}" method="POST">
                    @csrf
                    @if ($sale)
                        @method('PUT')
                    @endif
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="client_id" class="form-label">Cliente</label>
                                    <select id="client_id" name="client_id" class="form-select">
                                        <option value="">Venda sem cliente</option>
                                        @foreach ($clients as $client)
                                            <option value="{{ $client->id }}" @selected(old('client_id', $sale?->client_id) == $client->id)>
                                                {{ $client->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="sale_date" class="form-label">Data da venda</label>
                                    <input id="sale_date" name="sale_date" type="date" class="form-control"
                                        value="{{ old('sale_date', $sale?->saleDate?->format('Y-m-d') ?? now()->toDateString()) }}"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="product_id" class="form-label">Produto</label>
                                    <select id="product_id" name="product_id" class="form-select" required>
                                        <option value="">Selecione um produto</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" @selected((string) old('product_id', $sale?->items->first()?->product_id) === (string) $product->id)>
                                                {{ $product->name }} —
                                                {{ number_format((float) $product->sellingPrice, 2, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantidade</label>
                                    <input id="quantity" name="quantity" type="number" class="form-control" min="1"
                                        value="{{ old('quantity', $sale?->items->first()?->quantity ?? 1) }}" required>
                                </div>
                                  <div class="col-md-6 mb-3">
                                    <label for="product_id" class="form-label">Produto</label>
                                    <select id="product_id" name="product_id" class="form-select" required>
                                        <option value="">Selecione um produto</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" @selected((string) old('product_id', $sale?->items->first()?->product_id) === (string) $product->id)>
                                                {{ $product->sellingPrice }} 
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        {{ $sale ? 'Guardar alterações' : 'Registar venda' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        @endsection

@extends('layouts.admin.main')
@section('title', 'Nova venda')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Nova venda</h4>
                <h6>Caixa: registe vários produtos, receba em Kz e calcule o troco</h6>
            </div>
        </div>
        <form id="sale-form" action="{{ $sale ? route('sales.update', $sale) : route('sales.store') }}" method="POST">
            @csrf
            @if ($sale)
                @method('PUT')
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="sale_date" class="form-label">Data da venda</label>
                            <input id="sale_date" name="sale_date" type="date" class="form-control"
                                value="{{ old('sale_date', $sale?->saleDate?->format('Y-m-d') ?? now()->toDateString()) }}"
                                required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="client_type" class="form-label">Tipo de cliente</label>
                            <select id="client_type" name="client_type" class="form-select">
                                <option value="final" @selected(old('client_type', $sale?->client_id ? 'registered' : 'final') === 'final')>
                                    Consumidor final
                                </option>
                                <option value="registered" @selected(old('client_type', $sale?->client_id ? 'registered' : 'final') === 'registered')>
                                    Cliente registado
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3" id="registered-client-field">
                            <label for="client_id" class="form-label">Cliente</label>
                            <select id="client_id" name="client_id" class="form-select">
                                <option value="">Seleccione um cliente</option>
                                @foreach ($clients as $client)
                                    <option value="{{ $client->id }}" @selected((string) old('client_id', $sale?->client_id ?? '') === (string) $client->id)>
                                        {{ $client->name }} · {{ $client->phone }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row align-items-end g-3">
                        <div class="col-md-7 mb-3">
                            <label for="barcode-scanner" class="form-label">Ler código de barras</label>
                            <input id="barcode-scanner" type="text" class="form-control"
                                placeholder="Leia o código de barras e prima Enter" autocomplete="off">
                            <small class="text-muted">Também aceita o código interno do produto.</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="product-picker" class="form-label">Ou seleccionar produto</label>
                            <select id="product-picker" class="form-select">
                                <option value="">Seleccione um produto</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @disabled($product->quantity <= 0)>
                                        {{ $product->name }} · {{ $product->barcode ?: $product->code }}
                                        · Stock: {{ $product->quantity }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1 mb-3">
                            <button id="add-product" type="button" class="btn btn-primary w-100"
                                aria-label="Adicionar produto">+</button>
                        </div>
                    </div>
                    <div id="sale-feedback" class="text-danger mb-3" role="status" aria-live="polite"></div>

                    <div class="table-responsive mb-4">
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Código de barras</th>
                                    <th>Preço unitário</th>
                                    <th>Quantidade</th>
                                    <th>Subtotal</th>
                                    <th>Acção</th>
                                </tr>
                            </thead>
                            <tbody id="sale-items"></tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">Total da venda</th>
                                    <th id="sale-total" class="text-end">0,00 Kz</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="paid" class="form-label">Valor recebido (Kz)</label>
                            <input id="paid" name="amount_paid" type="number" class="form-control" step="0.01"
                                min="0" value="{{ old('amount_paid', $sale?->amountPaid) }}" required>
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button id="pay-exact" type="button" class="btn btn-outline-primary mb-3">
                                Receber valor exacto
                            </button>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="change" class="form-label">Troco (Kz)</label>
                            <input id="change" type="text" class="form-control fw-bold" value="0,00" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Observações</label>
                        <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="1000">{{ old('notes', $sale?->notes) }}</textarea>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit"
                        class="btn btn-primary">{{ $sale ? 'Guardar alterações' : 'Registar venda' }}</button>
                </div>
            </div>
        </form>
    </div>
@endsection

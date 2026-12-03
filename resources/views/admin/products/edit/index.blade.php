@extends('layouts.main')
@section('title', 'Editar Produto')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar Produto</h4>
                <h6>Atualize os dados de {{ $product->name }}</h6>
            </div>
            <div class="page-btn">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Voltar aos produtos</a>
            </div>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nome do produto</label>
                                    <input id="name" type="text" name="name" class="form-control"
                                        value="{{ old('name', $product->name) }}">
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="sellingPrice" class="form-label">Preço de compra</label>
                                    <input id="sellingPrice" type="number" name="sellingPrice" class="form-control"
                                        value="{{ old('sellingPrice', $product->sellingPrice) }}">
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="purchasePrice" class="form-label">Preço de venda</label>
                                    <input id="purchasePrice" type="number" name="purchasePrice" class="form-control"
                                        value="{{ old('purchasePrice', $product->purchasePrice) }}">
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="supplier_id" class="form-label">Fornecedor</label>
                                    <select id="supplier_id" name="supplier_id" class="form-select" required>
                                        <option value="">Selecione um fornecedor</option>
                                        @foreach ($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}"
                                                {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantidade</label>
                                    <input id="quantity" type="number" name="quantity" class="form-control"
                                        value="{{ old('quantity', $product->quantity) }}">
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="entryDate" class="form-label">Data de Entrada</label>
                                    <input id="entryDate" type="date" name="entryDate" class="form-control"
                                        value="{{ old('entryDate', $product->entryDate) }}">
                                </div>
                            </div>
                            <div class="col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="expirationDate" class="form-label">Data de validade</label>
                                    <input id="expirationDate" type="date" name="expirationDate" class="form-control"
                                        value="{{ old('expirationDate', $product->expirationDate) }}">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar alterações</button>
                    </div>
                </div>
        </form>
    </div>
@endsection

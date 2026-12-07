@extends('layouts.main')
@section('title', 'Editar Produto')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar Produto</h4>
                <h6>Atualize os dados de {{ $product->name }}</h6>
            </div>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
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
                                <label for="sellingPrice" class="form-label">Preço de venda</label>
                                <input id="sellingPrice" type="number" name="sellingPrice" class="form-control"
                                    value="{{ old('sellingPrice', $product->sellingPrice) }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Quantidade</label>
                                <input id="quantity" type="number" name="quantity" class="form-control"
                                    value="{{ old('quantity', $product->quantity) }}">
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="purchasePrice" class="form-label">Preço de compra</label>
                                <input id="purchasePrice" type="number" name="purchasePrice" class="form-control"
                                    value="{{ old('purchasePrice', $product->purchasePrice) }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="categories_id" class="form-label">Categoria</label>
                                <select id="categories_id" name="categories_id" class="form-select" required>
                                    <option value="">Selecione uma categoria</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('categories_id', $product->categories_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categories_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="subcategory_id" class="form-label">Subcategoria</label>
                                <select id="subcategory_id" name="subcategory_id" class="form-select" required disabled>
                                    <option value="">Selecione uma categoria primeiro</option>
                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            data-category-id="{{ $subcategory->category_id }}"
                                            {{ old('subcategory_id', $product->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subcategory_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                       
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="entryDate" class="form-label">Data de entrada</label>
                                <input id="entryDate" type="date" name="entryDate" class="form-control"
                                    value="{{ old('entryDate', $product->entryDate) }}">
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
                                @error('supplier_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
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

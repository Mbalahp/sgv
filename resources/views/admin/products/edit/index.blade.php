{{-- View de edição do produto. --}}
@extends('layouts.admin.main')
@section('title', 'Edit Product')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Editar Produto</h4>
                    <h6>Atualize os dados de {{ $product->name }}</h6>
                </div>
            </div>
            <ul class="table-top-head">
            </ul>
        </div>
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="add-product">
                <div class="accordions-items-seperate" id="accordionSpacingExample">
                    <div class="accordion-item border mb-4">
                        <h2 class="accordion-header" id="headingSpacingOne">
                            <div class="bg-white p-3">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-flex align-items-center"><i data-feather="info"
                                            class="text-primary me-2"></i><span>Informações do produto</span></h5>
                                </div>
                            </div>
                        </h2>
                        <div aria-labelledby="headingSpacingOne">
                            <div class="accordion-body border-top">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Nome do produto</label>
                                            <input type="text" name="name" class="form-control"
                                                value="{{ old('name', $product->name) }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="barcode" class="form-label">Código de barras</label>
                                            <div class="input-group">
                                                <input id="barcode" type="text" name="barcode" class="form-control"
                                                    value="{{ old('barcode', $product->barcode) }}" maxlength="80"
                                                    autocomplete="off">
                                                <button id="generate-barcode" type="button" class="btn btn-primary">
                                                    Gerar EAN-13
                                                </button>
                                            </div>
                                            <small class="text-muted">Gera um código EAN-13 interno com prefixo 20.</small>
                                            @error('barcode')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="image" class="form-label">Imagem do produto</label>
                                            @if ($product->imagePath)
                                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->imagePath) }}"
                                                    alt="{{ $product->name }}" class="img-thumbnail d-block mb-2"
                                                    style="max-width: 160px; max-height: 120px; object-fit: cover;">
                                            @endif
                                            <input id="image" type="file" name="image" class="form-control"
                                                accept="image/jpeg,image/png,image/webp">
                                            <small class="text-muted">Deixe vazio para manter a imagem actual. Máximo 5 MB.</small>
                                            @error('image')
                                                <small class="text-danger d-block">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="unidade" class="form-label">Unidade</label>
                                            <select id="unidade" name="unit" class="form-select" required>
                                                <option value="">Selecione uma unidade</option>
                                                @foreach (\App\Models\Product::UNIDADES as $valor => $texto)
                                                    <option value="{{ $valor }}" @selected(old('unit', $product->unit) === $valor)>
                                                        {{ $texto }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('unit')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12 d-none" id="quantity-field">
                                        <div class="mb-3">
                                            <label for="quantity" class="form-label" id="quantity-label">Quantidade</label>
                                            <input id="quantity" type="number" name="quantity" class="form-control"
                                                value="{{ old('quantity', $product->quantity) }}" min="0" required
                                                disabled>
                                            @error('quantity')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Preço de compra</label>
                                            <input id="purchasePrice" type="number" name="purchasePrice"
                                                class="form-control"
                                                value="{{ old('purchasePrice', $product->purchasePrice) }}"
                                                step="0.01" min="0" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Preço de venda</label>
                                            {{-- Campo somente leitura; o valor é recalculado a partir do preço de compra. --}}
                                            <input id="sellingPrice" type="number" name="sellingPrice"
                                                class="form-control"
                                                value="{{ old('sellingPrice', $product->sellingPrice) }}"
                                                step="0.01" readonly required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Categoria</label>
                                            {{-- Selecionar uma categoria ativa as subcategorias correspondentes. --}}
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
                                            <label class="form-label">Subcategoria</label>
                                            {{-- O campo começa desativado até que uma categoria seja selecionada. --}}
                                            <select id="subcategory_id" name="subcategory_id" class="form-select"
                                                required disabled>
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
                                {{-- A marca fica sempre visível, mas só pode ser preenchida após selecionar uma subcategoria. --}}
                                <div class="row">
                                    <div class="col-sm-6 col-12" id="brand-field">
                                        <div class="mb-3">
                                            <label for="brand" class="form-label">Marca</label>
                                            <input id="brand" type="text" name="brand" class="form-control"
                                                value="{{ old('brand', $product->brand) }}" maxlength="255" disabled
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Fornecedor</label>
                                            <select name="supplier_id" class="form-select" required>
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
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Data de fabrico</label>
                                            <input type="date" name="manufacturingDate" class="form-control"
                                                value="{{ old('manufacturingDate', $product->manufacturingDate) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Data de EXP</label>
                                            <input type="date" name="expirationDate" class="form-control"
                                                value="{{ old('expirationDate', $product->expirationDate) }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                                        <button type="submit" class="btn btn-primary">
                                            Salvar alterações
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
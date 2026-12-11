@extends('layouts.main')
@section('title', 'Products')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Produtos</h4>
                    <h6>Listagem de produtos</h6>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="page-btn">
                    <a href="{{ route('products.create') }}" class="btn btn-primary"><i
                            class="ti ti-circle-plus me-1"></i>Novo produtos</a>
                </div>
                <div class="page-btn import">
                    <a href="{{ route('products.report') }}" class="btn btn-primary color"><i data-feather="download"
                            class="me-2"></i>Gerar relatorio</a>
                </div>
                <!--
                <div class="page-btn">
                    <div class="dropdown">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Categorias
                        </button>
                        <ul class="dropdown-menu p-2">
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                    data-bs-target="#add-category">
                                    <i class="ti ti-circle-plus me-2"></i>Nova categoria
                                </button>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('categories.index') }}">Listagem</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="page-btn">
                    <div class="dropdown">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Subcategorias
                        </button>
                        <ul class="dropdown-menu p-2">
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                    data-bs-target="#add-subcategory">
                                    <i class="ti ti-circle-plus me-2"></i>Nova subcategoria
                                </button>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('subcategories.index') }}">Listagem</a>
                            </li>
                        </ul>
                    </div>
                </div>
            -->
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <form action="{{ route('products.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-3 col-md-6">
                            <label for="search" class="form-label"></label>
                            <input id="search" type="search" name="search" class="form-control"
                                value="{{ $filters['search'] }}" placeholder="Pesquisar">
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <label for="status" class="form-label">Estado do stock e validade</label>
                            <select id="status" name="status" class="form-select">
                                @foreach ($statusOptions as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['status'] === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="supplier_id" class="form-label">Fornecedor</label>
                            <select id="supplier_id" name="supplier_id" class="form-select">
                                <option value="">Todos</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected((string) $filters['supplier_id'] === (string) $supplier->id)>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label for="categories_id" class="form-label">Categoria</label>
                            <select id="categories_id" name="categories_id" class="form-select">
                                <option value="">Todas</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) $filters['categories_id'] === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                            <a href="{{ route('products.index') }}" class="btn btn-light">Limpar</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead class="thead-light">
                            <tr>
                                <th>Produto</th>
                                {{-- A marca é mostrada ao lado do nome do produto. --}}
                                <th>Marca</th>
                                <th>Preço de venda</th>
                                <th>Preço de compra</th>
                                <th>Validade</th>
                                <th class="text-end">Quantidade</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                    </td>
                                    {{-- Usa N/A quando o produto antigo não tiver marca registrada. --}}
                                    <td>{{ $product->brand ?: 'N/A' }}</td>
                                    <td>{{ $product->sellingPrice ?? 'N/A' }}</td>
                                    <td>{{ $product->purchasePrice ?? 'N/A' }}</td>
                                    <td>
                                        {{ $product->expirationDate ? \Illuminate\Support\Carbon::parse($product->expirationDate)->format('d/m/Y') : 'N/A' }}
                                    </td>
                                    <td class="text-end">{{ $product->quantity }}</td>
                                    <td>
                                        @if ($product->expirationDate && $product->expirationDate < $today)
                                            <span class="badge bg-danger">Vencido</span>
                                        @elseif ($product->expirationDate && $product->expirationDate <= $expirationLimit)
                                            <span class="badge bg-warning">A vencer</span>
                                        @endif

                                        @if ($product->quantity <= 0)
                                            <span class="badge bg-danger">Sem stock</span>
                                        @elseif ($product->quantity <= $lowStockThreshold)
                                            <span class="badge bg-warning">Stock baixo</span>
                                        @else
                                            <span class="badge bg-success">Stock normal</span>
                                        @endif
                                    </td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            {{-- Metodo para mostrar produto --}}
                                            <a class="me-2 edit-icon p-2" href="{{ route('products.show', $product) }}">
                                                <i data-feather="eye" class="feather-eye"></i>
                                            </a>
                                            {{-- Metodo para editar produto --}}
                                            <a class="me-2 p-2" href="{{ route('products.edit', $product) }}">
                                                <i data-feather="edit" class="feather-edit"></i>
                                            </a>
                                            {{-- Metodo para apagar produto --}}
                                            <a class="confirm-text p-2" href="javascript:void(0);"
                                                onclick="if(confirm('Remover este produto?')) { document.getElementById('delete-form-{{ $product->id }}').submit(); }"
                                                aria-label="Remover {{ $product->name }}">
                                                <i data-feather="trash-2" class="feather-trash-2"></i>
                                            </a>
                                            <form id="delete-form-{{ $product->id }}"
                                                action="{{ route('products.destroy', $product) }}" method="POST"
                                                class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Nenhum produto encontrado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Categorias e subcategorias adicionar -->
    <div class="modal fade" id="add-category">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Nova categoria</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="category-name" class="form-label">
                                Categoria<span class="text-danger ms-1">*</span>
                            </label>
                            <input id="category-name" type="text" name="name" class="form-control"
                                value="{{ old('name') }}" maxlength="255" required>
                        </div>
                        <div class="mb-3">
                            <label for="category-description" class="form-label">Descrição</label>
                            <input id="category-description" type="text" name="description" class="form-control"
                                value="{{ old('description') }}" maxlength="255">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Adicionar categoria</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="add-subcategory">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Nova Subcategoria</h4>
                    </div>
                    <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('subcategories.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="category-name" class="form-label">
                                Subcategoria<span class="text-danger ms-1">*</span>
                            </label>
                            <input id="category-name" type="text" name="name" class="form-control"
                                value="{{ old('name') }}" maxlength="255" required>
                        </div>
                        <div class="mb-3">
                            <label for="category-description" class="form-label">Descrição</label>
                            <input id="category-description" type="text" name="description" class="form-control"
                                value="{{ old('description') }}" maxlength="255">
                        </div>
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Categoria</label><span class="text-danger ms-1">*</span>
                            <select id="category_id" name="category_id" class="form-select" required>
                                <option value="">Selecione uma categoria</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Adicionar subcategoria</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
@endsection

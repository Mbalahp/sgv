@extends('layouts.main')
@section('title', 'produtos')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Produtos</h4>
                    <h6>Listagem de produtos</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <div class="page-btn">
                    <a href="{{ route('products.create') }}" class="btn btn-primary"><i
                            class="ti ti-circle-plus me-1"></i>Adicionar produtos</a>
                </div>
                <div class="page-btn import">
                    <a href="{{ route('products.report') }}" class="btn btn-primary color"><i
                            data-feather="download" class="me-2"></i>Gerar relatorio</a>
                </div>
            </ul>
        </div>
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <div class="search-set">
                    <div class="search-input">
                        <span class="btn-searchset"><i class="ti ti-search fs-14 feather-search"></i></span>
                    </div>
                </div>

            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable">
                        <thead class="thead-light">
                            <tr>
                                <th class="no-sort">
                                    <label class="checkboxs">
                                        <input type="checkbox" id="select-all">
                                        
                                    </label>
                                </th>
                                <th>Produto</th>
                                <th>Categoria</th>
                                <th>Subcategoria</th>
                                <th>Fornecedor</th>
                                <th>Preço de compra</th>
                                <th>Preço de venda</th>
                                <th>Quantidade</th>
                                <th>Data de validade</th>
                                <th>Data de Entrada</th>
                                <th>Hora de registro</th>
                                <th class="no-sort"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <label class="checkboxs">
                                            <input type="checkbox" value="{{ $product->id }}">
                                        </label>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                    <td>{{ $product->subcategory?->name ?? 'N/A' }}</td>
                                    <td>{{ $product->supplier->name ?? 'N/A' }}</td>
                                    <td>{{ $product->purchasePrice }}</td>
                                    <td>{{ $product->sellingPrice }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->expirationDate }}</td>
                                    <td>{{ $product->entryDate }}</td>
                                    <td>{{ $product->created_at?->format('H:i') ?? 'N/A' }}</td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            {{-- Metodo para mostrar fornecedores --}}
                                            <a class="me-2 edit-icon p-2" href="{{ route('products.show', $product) }}">
                                                <i data-feather="eye" class="feather-eye"></i>
                                            </a>
                                            {{-- Metodo para editar fornecedores --}}
                                            <a class="me-2 p-2" href="{{ route('products.edit', $product) }}">
                                                <i data-feather="edit" class="feather-edit"></i>
                                            </a>
                                            {{-- Metodo para apagar fornecedores --}}
                                            <a class="confirm-text p-2" href="javascript:void(0);"
                                                onclick="if(confirm('Remover este fornecedor?')) { document.getElementById('delete-form-{{ $product->id }}').submit(); }"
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
                                    <td colspan="12" class="text-center">Nenhum produto cadastrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /product list -->
    </div>
@endsection

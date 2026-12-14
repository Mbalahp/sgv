{{-- View de listagem das categorias. --}}
@extends('layouts.admin.main')
@section('title', 'Product Category List')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/css/dataTables.bootstrap5.min.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Categorias</h4>
                    <h6>Listagem de categorias</h6>
                </div>
            </div>

            <ul class="table-top-head">
                <div class="page-btn">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#add-category">
                        <i class="ti ti-circle-plus me-2"></i>Nova categoria
                    </button>
                </div>
                <div class="page-btn import">
                    <a href="{{ route('categories.report') }}" class="btn btn-primary color"><i data-feather="download"
                            class="me-2"></i>Gerar relatorio</a>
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
                    <table class="table" id="categories-table">
                        <thead class="thead-light">
                            <tr>
                                <th class="no-sort">
                                    <label class="checkboxs">
                                        <input type="checkbox" id="select-all">
                                    </label>
                                </th>
                                <th>Nome da categoria</th>
                                <th>Descrição</th>
                                <th class="no-sort"></th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Listagem --}}
                            @foreach ($categories as $item)
                                <tr class="category-row">
                                    <td>
                                        <label class="checkboxs">
                                            <input type="checkbox" value="{{ $item->id }}">
                                        </label>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ route('categories.show', $item) }}">{{ $item->name }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $item->description }}</td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            {{-- Metodo para mostrar categoria --}}
                                            <a class="me-2 edit-icon p-2" href="{{ route('categories.show', $item) }}">
                                                <i data-feather="eye" class="feather-eye"></i>
                                            </a>
                                            {{-- Metodo para editar categoria --}}
                                            <a class="me-2 p-2" href="{{ route('categories.edit', $item) }}">
                                                <i data-feather="edit" class="feather-edit"></i>
                                            </a>
                                            {{-- Metodo para apagar categoria --}}
                                            <a class="confirm-text p-2" href="javascript:void(0);"
                                                onclick="if(confirm('Remover esta categoria?')) { document.getElementById('delete-form-{{ $item->id }}').submit(); }"
                                                aria-label="Remover {{ $item->name }}">
                                                <i data-feather="trash-2" class="feather-trash-2"></i>
                                            </a>
                                            <form id="delete-form-{{ $item->id }}"
                                                action="{{ route('categories.destroy', $item) }}" method="POST"
                                                class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            @if ($categories->isEmpty())
                                <tr id="no-results">
                                    <td colspan="4" class="text-center">Nenhuma categoria encontrada.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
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

     
    </div>
@endsection

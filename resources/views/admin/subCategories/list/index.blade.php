@extends('layouts.main')
@section('title', 'Subcategories')
@section('content')
     <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Subcategorias</h4>
                    <h6>Listagem de subcategorias</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <div class="page-btn">
                    <a href="{{ route('subcategories.create') }}" class="btn btn-primary"><i
                            class="ti ti-circle-plus me-1"></i>Nova subcategoria</a>
                </div>
                <div class="page-btn import">
                    <a href="{{ route('subcategories.report') }}" class="btn btn-primary color"><i data-feather="download"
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
                        <table class="table" id="subcategories-table">
                            <thead class="thead-light">
                                <tr>
                                    <th class="no-sort">
                                        <label class="checkboxs">
                                            <input type="checkbox" id="select-all">
                                        </label>
                                    </th>
                                    <th>Nome da subcategoria</th>
                                    <th>Categoria</th>
                                    <th>Descrição</th>
                                    <th class="no-sort"></th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Listagem --}}
                                @foreach ($subcategories as $item)
                                    <tr class="subcategory-row">
                                        <td>
                                            <label class="checkboxs">
                                                <input type="checkbox" value="{{ $item->id }}">
                                            </label>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('subcategories.show', $item) }}">{{ $item->name }}</a>
                                            </div>
                                        </td>
                                        <td>{{ $item->category?->name ?? 'N/A' }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td class="action-table-data">
                                            <div class="edit-delete-action">
                                                <a class="me-2 edit-icon p-2" href="{{ route('subcategories.show', $item) }}">
                                                    <i data-feather="eye" class="feather-eye"></i>
                                                </a>
                                                <a class="me-2 p-2" href="{{ route('subcategories.edit', $item) }}">
                                                    <i data-feather="edit" class="feather-edit"></i>
                                                </a>
                                                <a class="confirm-text p-2" href="javascript:void(0);"
                                                    onclick="if(confirm('Remover esta subcategoria?')) { document.getElementById('delete-form-{{ $item->id }}').submit(); }"
                                                    aria-label="Remover {{ $item->name }}">
                                                    <i data-feather="trash-2" class="feather-trash-2"></i>
                                                </a>
                                                <form id="delete-form-{{ $item->id }}"
                                                    action="{{ route('subcategories.destroy', $item) }}" method="POST"
                                                    class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($subcategories->isEmpty())
                                    <tr id="no-results">
                                        <td colspan="5" class="text-center">Nenhuma subcategoria encontrada.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    {{ $subcategories->links() }}
                </div>
            </div>
        </div>
    <!-- Mobile Input -->
@endsection


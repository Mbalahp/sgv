{{-- View de listagem dos fornecedores. --}}
@extends('layouts.admin.main')
@section('title', 'Suppliers')
@section('content')
    {{-- Esta blade serve pra listagem dos fornecedores e para apresentar as funções do CRUD --}}
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Fornecedores</h4>
                    <h6>Listagem de fornecedores</h6>
                </div>

            </div>
            <ul class="table-top-head">
                <div class="page-btn">
                    <a href="{{ route('suppliers.create') }}" class="btn btn-primary"><i
                            class="ti ti-circle-plus me-1"></i>Novo fornecedor</a>
                </div>
                <div class="page-btn import">
                    <a href="{{ route('suppliers.report') }}" class="btn btn-primary color"><i data-feather="download"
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
                    <table class="table" id="suppliers-table">
                        <thead class="thead-light">
                            <tr>
                                <th class="no-sort">
                                    <label class="checkboxs">
                                        <input type="checkbox" id="select-all">
                                    </label>
                                </th>
                                <th>Nome do Fornecedor</th>
                                <th>Tipo de produto</th>
                                <th>Email</th>
                                <th>Estado</th>
                                <th class="no-sort"></th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Listagem --}}
                            @foreach ($supplier as $item)
                                <tr class="supplier-row">
                                    <td>
                                        <label class="checkboxs">
                                            <input type="checkbox" value="{{ $item->id }}">
                                        </label>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ route('suppliers.show', $item) }}">{{ $item->name }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $item->produtType }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>
                                        @if ($item->status === 'pendente')
                                            <span class="badge bg-warning text-dark">Pendente</span>
                                        @elseif ($item->status === 'rejeitado')
                                            <span class="badge bg-danger">Rejeitado</span>
                                        @else
                                            <span class="badge bg-success">Aprovado</span>
                                        @endif
                                    </td>
                                    <td class="action-table-data">
                                        <div class="edit-delete-action">
                                            {{-- Aceitar pedido de fornecedor --}}
                                            @if ($item->status === 'pendente')
                                                <form action="{{ route('suppliers.approve', $item) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-success me-1">Aceitar</button>
                                                </form>
                                            @endif
                                            {{-- Rejeitar pedido de fornecedor --}}
                                            @if ($item->status === 'pendente')
                                                <form action="{{ route('suppliers.reject', $item) }}" method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Rejeitar este fornecedor?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-danger me-2">Rejeitar</button>
                                                </form>
                                            @endif
                                            {{-- Metodo para mostrar fornecedores --}}
                                            <a class="me-2 edit-icon p-2" href="{{ route('suppliers.show', $item) }}">
                                                <i data-feather="eye" class="feather-eye"></i>
                                            </a>
                                            {{-- Metodo para editar fornecedores --}}
                                            <a class="me-2 p-2" href="{{ route('suppliers.edit', $item) }}">
                                                <i data-feather="edit" class="feather-edit"></i>
                                            </a>
                                            {{-- Metodo para apagar fornecedores --}}
                                            <a class="confirm-text p-2" href="javascript:void(0);"
                                                onclick="if(confirm('Remover este fornecedor?')) { document.getElementById('delete-form-{{ $item->id }}').submit(); }"
                                                aria-label="Remover {{ $item->name }}">
                                                <i data-feather="trash-2" class="feather-trash-2"></i>
                                            </a>
                                            <form id="delete-form-{{ $item->id }}"
                                                action="{{ route('suppliers.destroy', $item) }}" method="POST"
                                                class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="no-results" style="{{ count($supplier) ? 'display: none;' : '' }}">
                                <td colspan="6" class="text-center">Nenhum fornecedor encontrado.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

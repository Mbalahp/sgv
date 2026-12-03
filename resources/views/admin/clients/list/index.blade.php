@extends('layouts.main')
@section('title', 'Clients')
@section('content')
 <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Clientes</h4>
                    <h6>Listagem de clientes</h6>
                </div>
            </div>
            <ul class="table-top-head">
                <div class="page-btn">
                    <a href="{{ route('clients.create') }}" class="btn btn-primary"><i
                            class="ti ti-circle-plus me-1"></i>Adicionar clientes</a>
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
                                            <span class="checkmarks"></span>
                                        </label>
                                    </th>
                                    <th>Nome do cliente</th>
                                    <th>Contacto</th>
                                    <th class="no-sort"></th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Listagem --}}
                                @foreach ($clients as $item)
                                    <tr class="supplier-row">
                                        <td>
                                            <label class="checkboxs">
                                                <input type="checkbox" value="{{ $item->id }}">
                                                <span class="checkmarks"></span>
                                            </label>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('clients.show', $item) }}">{{ $item->name }}</a>
                                            </div>
                                        </td>
                                        <td>{{ $item->phone }}</td>
                                        <td class="action-table-data">
                                            <div class="edit-delete-action">
                                                {{-- Metodo para mostrar cliente --}}
                                                <a class="me-2 edit-icon p-2" href="{{ route('clients.show', $item) }}">
                                                    <i data-feather="eye" class="feather-eye"></i>
                                                </a>
                                                {{-- Metodo para editar cliente --}}
                                                <a class="me-2 p-2" href="{{ route('clients.edit', $item) }}">
                                                    <i data-feather="edit" class="feather-edit"></i>
                                                </a>
                                                {{-- Metodo para apagar cliente --}}
                                                <a class="confirm-text p-2" href="javascript:void(0);"
                                                    onclick="if(confirm('Remover este cliente?')) { document.getElementById('delete-form-{{ $item->id }}').submit(); }"
                                                    aria-label="Remover {{ $item->name }}">
                                                    <i data-feather="trash-2" class="feather-trash-2"></i>
                                                </a>
                                                <form id="delete-form-{{ $item->id }}"
                                                    action="{{ route('clients.destroy', $item) }}" method="POST"
                                                    class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($clients->isEmpty())
                                    <tr id="no-results">
                                        <td colspan="4" class="text-center">Nenhum cliente encontrado.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>



    <!-- Mobile Input -->
@endsection


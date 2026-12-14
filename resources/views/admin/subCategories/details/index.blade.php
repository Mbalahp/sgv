{{-- View de detalhes da subcategoria. --}}
@extends('layouts.admin.main')
@section('title', 'Subcategory Details')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Detalhes da subcategoria</h4>
                </div>
            </div>
            <ul class="table-top-head"></ul>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row justify-content-between align-items-center border-bottom mb-3 row-gap-4">
                    <div class="col-md-6">
                        <div class="mb-2 invoice-logo">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end mb-3">
                            <h5 class="text-gray mb-1">Subcategoria <span class="text-primary">#{{ $subcategory->id }}</span></h5>
                            <p class="mb-1 fw-medium">Data de cadastro: <span class="text-dark">{{ $subcategory->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom mb-3">
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Subcategoria</p>
                        <div>
                            <h4 class="mb-1">{{ $subcategory->name }}</h4>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Categoria</p>
                        <div>
                            <p class="mb-1">Nome: <span class="text-dark">{{ $subcategory->category?->name ?? 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="fw-medium">Informações da subcategoria</p>
                    <div class="table-responsive mb-3">
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th></th>
                                    <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><h6>Descrição</h6></td>
                                    <td class="text-gray-9 fw-medium text-end">{{ $subcategory->description ?: 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

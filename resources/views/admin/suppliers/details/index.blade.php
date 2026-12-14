{{-- View de detalhes do fornecedor. --}}
@extends('layouts.admin.main')
@section('title', 'Supplier Details')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Detalhes do fornecedor</h4>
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
                            <h5 class="text-gray mb-1">Fornecedor <span class="text-primary">#{{ $supplier->id }}</span></h5>
                            <p class="mb-1 fw-medium">Data de cadastro: <span class="text-dark">{{ $supplier->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom mb-3">
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Fornecedor</p>
                        <div>
                            <h4 class="mb-1">{{ $supplier->name }}</h4>
                            <p class="mb-1">Tipo de produto fornecido: <span class="text-dark">{{ $supplier->productType ?: 'N/A' }}</span></p>
                            <p class="mb-1">Endereço: <span class="text-dark">{{ $supplier->address ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Contacto</p>
                        <div>
                            <p class="mb-1">Email: <span class="text-dark">{{ $supplier->email ?: 'N/A' }}</span></p>
                            <p class="mb-1">Telefone: <span class="text-dark">{{ $supplier->phone ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <p class="text-dark mb-2 fw-semibold">Identificação</p>
                        <div>
                            <p class="mb-1">NIF: <span class="text-dark">{{ $supplier->nif ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

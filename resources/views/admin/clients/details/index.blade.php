{{-- View de detalhes do cliente. --}}
@extends('layouts.admin.main')
@section('title', 'Client Details')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4>Detalhes do cliente</h4>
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
                            <h5 class="text-gray mb-1">Cliente <span class="text-primary">#{{ $client->id }}</span></h5>
                            <p class="mb-1 fw-medium">Data de cadastro: <span class="text-dark">{{ $client->created_at?->format('d/m/Y H:i') ?? 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom mb-3">
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Cliente</p>
                        <div>
                            <h4 class="mb-1">{{ $client->name }}</h4>
                            <p class="mb-1">Contacto: <span class="text-dark">{{ $client->phone ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <p class="text-dark mb-2 fw-semibold">Identificação</p>
                        <div>
                            <p class="mb-1">NIF: <span class="text-dark">{{ $client->nif ?: 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

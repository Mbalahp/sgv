@extends('layouts.main')

@section('title', 'Novo Cliente')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Novo Cliente</h4>
                </div>
            </div>
            <ul class="table-top-head"></ul>
        </div>

        <form action="{{ route('clients.store') }}" method="POST" class="add-product-form">
            @csrf
            <div class="add-product">
                <div class="accordions-items-seperate" id="accordionSpacingExample">
                    <div class="accordion-item border mb-4">
                        <h2 class="accordion-header" id="headingSpacingOne">
                            <div class="accordion-button collapsed bg-white" data-bs-toggle="collapse"
                                data-bs-target="#SpacingOne" aria-expanded="true" aria-controls="SpacingOne">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-flex align-items-center">
                                        <i data-feather="info" class="text-primary me-2"></i>
                                        <span>Informações do cliente</span>
                                    </h5>
                                </div>
                            </div>
                        </h2>
                        <div id="SpacingOne" class="accordion-collapse collapse show"
                            aria-labelledby="headingSpacingOne">
                            <div class="accordion-body border-top">
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nome do cliente</label>
                                            <input id="name" type="text" name="name" class="form-control"
                                                value="{{ old('name') }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Contacto do cliente</label>
                                            <input id="phone" type="number" name="phone" class="form-control"
                                                value="{{ old('phone') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="nif" class="form-label">NIF do cliente</label>
                                            <input id="nif" type="number" name="nif" class="form-control"
                                                value="{{ old('nif') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" class="btn btn-primary">
                                        Adicionar cliente
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

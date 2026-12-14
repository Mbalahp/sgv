{{-- View de edição do cliente. --}}
@extends('layouts.admin.main')
@section('title', 'Edit Clients')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar informações do Cliente</h4>
                <h6>Atualize os dados de {{ $client->name }}</h6>
            </div>
        </div>

        <form action="{{ route('clients.update', $client) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nome do cliente</label>
                                <input id="name" type="text" name="name" class="form-control"
                                    value="{{ old('name', $client->name) }}" >
                            </div>
                        </div>
                         <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Contacto do cliente</label>
                                <input id="phone" type="tel" name="phone" class="form-control"
                                    value="{{ old('phone', $client->phone) }}" maxlength="16" >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-12">
                            <div class="mb-3">
                                <label for="nif" class="form-label">NIF do cliente</label>
                                <input id="nif" type="number" name="nif" class="form-control"
                                    value="{{ old('nif', $client->nif) }}" maxlength="9">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Salvar alterações</button>
                </div>
            </div>
        </form>
    </div>
@endsection


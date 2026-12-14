{{-- View de edição do fornecedor. --}}
@extends('layouts.admin.main')
@section('title', 'Edit Supplier')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar informações do fornecedor</h4>
                <h6>Atualize os dados de {{ $supplier->name }}</h6>
            </div>
        </div>

        <form action="{{ route('suppliers.update', $supplier) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nome do fornecedor</label>
                                <input id="name" type="text" name="name" class="form-control"
                                    value="{{ old('name', $supplier->name) }}" >
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="name" class="form-label">Contacto do fornecedor</label>
                                <input id="name" type="tel" name="phone" class="form-control"
                                    value="{{ old('phone', $supplier->phone) }}" required  maxlength="16" >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="name" class="form-label">Email do fornecedor</label>
                                <input id="name" type="text" name="email" class="form-control"
                                    value="{{ old('email', $supplier->email) }}" required >
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="name" class="form-label">Endereço do fornecedor</label>
                                <input id="name" type="text" name="address" class="form-control"
                                    value="{{ old('address', $supplier->address) }}" required >
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="name" class="form-label">Endereço do fornecedor</label>
                                <input id="name" type="number" name="nif" class="form-control"
                                    value="{{ old('nif', $supplier->nif) }}" maxlength="10" required >
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="productType" class="form-label">Tipo de produto fornecido</label>
                                <input id="productType" type="text" name="productType" class="form-control"
                                    value="{{ old('productType', $supplier->productType) }}" maxlength="255" required>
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

{{-- View de criação de fornecedor. --}}
@extends('layouts.admin.main')
@section('title', 'Create Supplier')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Novo Fornecedor</h4>
                </div>
            </div>
            <ul class="table-top-head">
            </ul>
        </div>
        <form action="{{ route('suppliers.store') }}" method="POST" class="add-product-form">

            @csrf
            <div class="add-product">
                <div class="accordions-items-seperate" id="accordionSpacingExample">
                    <div class="accordion-item border mb-4">
                        <h2 class="accordion-header" id="headingSpacingOne">
                            <div class="bg-white p-3">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-flex align-items-center"><i data-feather="info"
                                            class="text-primary me-2"></i><span>Informacoes do Fornecedor</span></h5>
                                </div>
                            </div>
                        </h2>
                        <div aria-labelledby="headingSpacingOne">
                            <div class="accordion-body border-top">
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Fornecdeor</label>
                                            <input type="text" name="name" class="form-control"
                                                value="{{ old('name') }}"required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Email do fornecdeor</label>
                                            <input type="text" name="email" class="form-control"
                                                value="{{ old('email') }}"required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Contacto do fornecdeor</label>
                                            <input type="tel" name="phone" class="form-control"
                                                value="{{ old('phone') }}"required  maxlength="16" >
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Endereço do fornecdeor</label>
                                            <input type="text" name="address" class="form-control"
                                                value="{{ old('address') }}"required>
                                        </div>
                                    </div>
                                     <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label class="form-label">NIF do fornecdeor</label>
                                            <input type="text" name="nif" class="form-control"
                                                value="{{ old('nif') }}" maxlength="10" required>
                                        </div>
                                    </div>
                                     <div class="col-sm-6 col-12">
                                         <div class="mb-3">
                                             <label class="form-label">Tipo de produto</label>
                                             <input type="text" name="productType" class="form-control"
                                                 value="{{ old('productType') }}" maxlength="255" required>
                                         </div>
                                     </div>
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" class="btn btn-primary">
                                        Adicionar Fornecedor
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

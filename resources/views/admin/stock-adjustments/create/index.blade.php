@extends('layouts.main')
@section('title', 'Add Adjustment')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Adjustment</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('stock-adjustments') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="search-form mb-3">
                        <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                        <div class="position-relative">
                            <input type="text" class="form-control" placeholder="Search Product" name="product" value="{{ old('product') }}">
                            <i data-feather="search" class="feather-search"></i>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Warehouse<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="warehouse">
                                    <option>Select</option>
                                    <option>Lavish Warehouse</option>
                                    <option>Quaint Warehouse</option>
                                    <option>Cool Warehouse</option>
                                    <option>Retail Supply Hub</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Reference Number<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="reference_number" value="{{ old('reference_number') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Store<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="store">
                                    <option>Select</option>
                                    <option>Electro Mart</option>
                                    <option>Quantum Gadgets</option>
                                    <option>Prime Bazaar</option>
                                    <option>Gadget World</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Responsible Person<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="responsible_person">
                                    <option>Select</option>
                                    <option>James Kirwin</option>
                                    <option>Francis Chang</option>
                                    <option>Gary Hennessy</option>
                                    <option>Eleanor Panek</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div>
                            <label class="form-label">Notes<span class="text-danger ms-1">*</span></label>
                            <textarea class="form-control" name="notes">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('stock-adjustments') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

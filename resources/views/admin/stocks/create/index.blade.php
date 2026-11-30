@extends('layouts.main')
@section('title', 'Add Stock')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Stock</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('stocks') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Warehouse <span class="text-danger ms-1">*</span></label>
                                <select class="select" name="warehouse">
                                    <option>Select</option>
                                    <option>Warehouse</option>
                                    <option>Quaint Warehouse</option>
                                    <option>Traditional Warehouse</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Store <span class="text-danger ms-1">*</span></label>
                                <select class="select" name="store">
                                    <option>Select</option>
                                    <option>Electro Mart</option>
                                    <option>Quantum Gadgets</option>
                                    <option>Prime Bazaar</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Responsible Person <span class="text-danger ms-1">*</span></label>
                                <select class="select" name="responsible_person">
                                    <option>Select</option>
                                    <option>James Kirwin</option>
                                    <option>Francis Chang</option>
                                    <option>Antonio Engle</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="search-form mb-0">
                                <label class="form-label">Product <span class="text-danger ms-1">*</span></label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" placeholder="Select Product" name="product" value="{{ old('product') }}">
                                    <i data-feather="search" class="feather-search"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('stocks') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

@extends('layouts.main')
@section('title', 'Add Transfer')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Transfer</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('stock-transfers') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Warehouse From <span class="text-danger ms-1">*</span></label>
                                <select class="select" name="warehouse_from">
                                    <option>Select</option>
                                    <option>Lobar Handy</option>
                                    <option>Quaint Warehouse</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Warehouse To <span class="text-danger ms-1">*</span></label>
                                <select class="select" name="warehouse_to">
                                    <option>Select</option>
                                    <option>Selosy</option>
                                    <option>Logerro</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Reference Number <span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="reference_number" value="{{ old('reference_number') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="search-form mb-3">
                                <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" placeholder="Search Product" name="product" value="{{ old('product') }}">
                                    <i data-feather="search" class="feather-search"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="search-form mb-0">
                                <label class="form-label">Notes <span class="text-danger ms-1">*</span></label>
                                <textarea class="form-control" name="notes">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('stock-transfers') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

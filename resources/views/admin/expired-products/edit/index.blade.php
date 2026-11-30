@extends('layouts.main')
@section('title', 'Edit Expired Product')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/intltelinput/css/intlTelInput.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/intltelinput/css/demo.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Expired Product</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('expired-products/' . ($expired_product->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">SKU<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="sku" value="{{ old('sku', $expired_product->sku ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Product Name<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="product_name">
                                    <option>Select</option>
                                    <option selected>Lenovo 3rd Generation</option>
                                    <option>Beats Pro</option>
                                    <option>Nike Jordan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Manufacturer Date<span class="text-danger ms-1">*</span></label>
                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker p-2 form-control" placeholder="24 Dec 2024" name="manufacturer_date" value="{{ old('manufacturer_date', $expired_product->manufacturer_date ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-0">
                                <label class="form-label">Expiry Date<span class="text-danger ms-1">*</span></label>
                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker p-2 form-control" placeholder="20 Dec 2026" name="expiry_date" value="{{ old('expiry_date', $expired_product->expiry_date ?? '') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('expired-products') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
    <script src="{{ asset('build/assets/plugins/intltelinput/js/intlTelInput.js') }}"></script>
@endpush

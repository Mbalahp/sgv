@extends('layouts.main')
@section('title', 'Edit Transfer')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Transfer</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('stock-transfers/' . ($stock_transfer->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Warehouse From<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="warehouse_from">
                                    <option>Lobar Handy</option>
                                    <option>Quaint Warehouse</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Warehouse To<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="warehouse_to">
                                    <option>Selosy</option>
                                    <option>Logerro</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Reference No<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="reference_no" value="{{ old('reference_no', $stock_transfer->reference_no ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 search-form">
                                <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" name="product" value="{{ old('product', $stock_transfer->product ?? '') }}">
                                    <i data-feather="search" class="feather-search"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="modal-body-table">
                                <div class="table-responsive">
                                    <table class="table  datanew">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>SKU</th>
                                                <th>Category</th>
                                                <th>Qty</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a href="javascript:void(0);" class="avatar avatar-md me-2">
                                                            <img src="{{ asset('build/assets/img/products/stock-img-02.png') }}" alt="product">
                                                        </a>
                                                        <a href="javascript:void(0);">Nike Jordan</a>
                                                    </div>
                                                </td>
                                                <td>PT002</td>
                                                <td>Nike</td>
                                                <td>
                                                    <div class="product-quantity bg-gray-transparent border-0">
                                                        <span class="quantity-btn"><i data-feather="minus-circle" class="feather-search"></i></span>
                                                        <input type="text" class="quntity-input bg-transparent" value="2">
                                                        <span class="quantity-btn">+<i data-feather="plus-circle" class="plus-circle"></i></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="edit-delete-action d-flex align-items-center justify-content-center">
                                                        <a class="p-2 d-flex align-items-center justify-content-center border rounded" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete">
                                                            <i data-feather="trash-2" class="feather-trash-2"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 search-form mb-0">
                                <label class="form-label">Notes<span class="text-danger ms-1">*</span></label>
                                <textarea class="form-control" name="notes">{{ old('notes', $stock_transfer->notes ?? '') }}</textarea>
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

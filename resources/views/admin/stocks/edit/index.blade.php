@extends('layouts.main')
@section('title', 'Edit Stock')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Stock</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('stocks/' . ($stock->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Warehouse <span class="text-danger ms-1">*</span></label>
                                <select class="select" name="warehouse">
                                    <option>Select</option>
                                    <option selected>Lavish Warehouse</option>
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
                                    <option selected>Electro Mart</option>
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
                                    <option selected>James Kirwin</option>
                                    <option>Francis Chang</option>
                                    <option>Antonio Engle</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="search-form mb-3">
                                <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                <div class="position-relative">
                                    <input type="text" class="form-control" placeholder="Select Product" name="product" value="{{ old('product', $stock->product ?? '') }}">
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
                                                <th class="no-sort"></th>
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
                                                    <div class="d-flex align-items-center justify-content-between edit-delete-action">
                                                        <a class="d-flex align-items-center border rounded p-2" href="javascript:void(0);">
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

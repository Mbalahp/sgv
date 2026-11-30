@extends('layouts.main')
@section('title', 'Edit Adjustment')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Adjustment</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('stock-adjustments/' . ($stock_adjustment->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="mb-3 search-form">
                        <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                        <div class="position-relative">
                            <input type="text" class="form-control" name="product" value="{{ old('product', $stock_adjustment->product ?? '') }}">
                            <i data-feather="search" class="feather-search"></i>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Warehouse<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="warehouse">
                                    <option>Select</option>
                                    <option selected>Lavish Warehouse</option>
                                    <option>Quaint Warehouse</option>
                                    <option>Cool Warehouse</option>
                                    <option>Retail Supply Hub</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Reference Number<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="reference_number" value="{{ old('reference_number', $stock_adjustment->reference_number ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="p-3 border bg-light rounded mb-3">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>SKU</th>
                                                <th>Category</th>
                                                <th>Qty</th>
                                                <th></th>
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
                                                    <div class="product-quantity border-0 bg-gray-transparent">
                                                        <span class="quantity-btn"><i data-feather="minus-circle" class="feather-search"></i></span>
                                                        <input type="text" class="quntity-input bg-transparent" value="2">
                                                        <span class="quantity-btn">+<i data-feather="plus-circle" class="plus-circle"></i></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="edit-delete-action d-flex align-items-center">
                                                        <a class="p-2 border rounded d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete">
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
                            <div class="mb-3">
                                <label class="form-label">Store<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="store">
                                    <option>Select</option>
                                    <option selected>Electro Mart</option>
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
                                    <option selected>James Kirwin</option>
                                    <option>Francis Chang</option>
                                    <option>Gary Hennessy</option>
                                    <option>Eleanor Panek</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Notes<span class="text-danger ms-1">*</span></label>
                                <textarea class="form-control" name="notes">{{ old('notes', $stock_adjustment->notes ?? '') }}</textarea>
                            </div>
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

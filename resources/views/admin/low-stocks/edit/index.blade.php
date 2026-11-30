@extends('layouts.main')
@section('title', 'Edit Low Stocks')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Low Stocks</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('low-stocks/' . ($low_stock->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label class="form-label">Warehouse<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="warehouse">
                                <option>Select</option>
                                <option selected>Lavish Warehouse</option>
                                <option>Quaint Warehouse</option>
                                <option>Traditional Warehouse</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label">Store<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="store">
                                <option>Select</option>
                                <option selected>Electro Mart</option>
                                <option>Quantum Gadgets</option>
                                <option>Prime Bazaar</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label">SKU<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="sku" value="{{ old('sku', $low_stock->sku ?? '') }}">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label">Category<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="category">
                                <option>Select</option>
                                <option selected>Laptop</option>
                                <option>Electronics</option>
                                <option>Shoe</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Product Name<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="product_name" value="{{ old('product_name', $low_stock->product_name ?? '') }}">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label">Qty<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="qty" value="{{ old('qty', $low_stock->qty ?? '') }}">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="form-label">Qty Alert<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="qty_alert" value="{{ old('qty_alert', $low_stock->qty_alert ?? '') }}">
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('low-stocks') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

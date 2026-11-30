@extends('layouts.main')
@section('title', 'Edit Purchase')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Purchase</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('purchases/' . ($purchase->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="mb-3 add-product">
                                <label class="form-label">Supplier Name<span class="text-danger ms-1">*</span></label>
                                <div class="row">
                                    <div class="col-lg-10 col-sm-10 col-10">
                                        <select class="select" name="supplier_name">
                                            <option>Select</option>
                                            <option>Apex Computers</option>
                                            <option>Dazzle Shoes</option>
                                            <option>Best Accessories</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-sm-2 col-2 ps-0">
                                        <div class="add-icon tab">
                                            <a href="javascript:void(0);"><i data-feather="plus-circle" class="feather-plus-circles"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Date<span class="text-danger ms-1">*</span></label>

                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="24 Dec 2024" name="date" value="{{ old('date', $purchase->date ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Supplier<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="supplier" value="{{ old('supplier', $purchase->supplier ?? '') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" placeholder="Search Product" name="product" value="{{ old('product', $purchase->product ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                        <div class="modal-body-table">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="bg-secondary-transparent p-3">Product Name</th>
                                            <th class="bg-secondary-transparent p-3">QTY</th>
                                            <th class="bg-secondary-transparent p-3">Purchase Price($) </th>
                                            <th class="bg-secondary-transparent p-3">Discount($) </th>
                                            <th class="bg-secondary-transparent p-3">Tax %</th>
                                            <th class="bg-secondary-transparent p-3">Tax Amount($)</th>
                                            <th class="text-end bg-secondary-transparent p-3">Unit Cost($)</th>
                                            <th class="text-end bg-secondary-transparent p-3">Total Cost ($) </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="p-4">
                                                <div class="d-flex align-items-center">
                                                    <a href="javascript:void(0);" class="avatar avatar-md me-2">
                                                        <img src="{{ asset('build/assets/img/products/stock-img-02.png') }}" alt="product">
                                                    </a>
                                                    <a href="javascript:void(0);">Nike Jordan</a>
                                                </div>
                                            </td>
                                            <td class="p-4"><div class="product-quantity">
                                                <span class="quantity-btn">+<i data-feather="plus-circle" class="plus-circle"></i></span>
                                                <input type="text" class="quntity-input" value="10">
                                                <span class="quantity-btn"><i data-feather="minus-circle" class="feather-search"></i></span>
                                            </div></td>
                                            <td class="p-4">300</td>
                                            <td class="p-4">50</td>
                                            <td class="p-4">0</td>
                                            <td class="p-4">0.00</td>
                                            <td class="p-4">300</td>
                                            <td class="p-4">600</td>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 float-md-right">
                            <div class="total-order m-2 mb-3 ms-auto">
                                <ul class="border-1 rounded-1">
                                    <li class="border-0 border-bottom">
                                        <h4 class="border-0">Order Tax</h4>
                                        <h5>$ 0.00</h5>
                                    </li>
                                    <li class="border-0 border-bottom">
                                        <h4 class="border-0">Discount</h4>
                                        <h5>$ 0.00</h5>
                                    </li>
                                    <li class="border-0 border-bottom">
                                        <h4 class="border-0">Shipping</h4>
                                        <h5>$ 0.00</h5>
                                    </li>
                                    <li class="total border-0">
                                        <h4 class="border-0">Grand Total</h4>
                                        <h5>$1800.00</h5>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Order Tax<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="order_tax" value="{{ old('order_tax', $purchase->order_tax ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Discount<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="discount" value="{{ old('discount', $purchase->discount ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Shipping<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="shipping" value="{{ old('shipping', $purchase->shipping ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Status<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="status">
                                    <option>Select</option>
                                    <option>Received</option>
                                    <option>Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3 summer-description-box">
                                <label class="form-label">Description</label>
                                <div class="editor pages-editor">
                                    <p class="mt-1">Maximum 60 Words</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('purchases') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

@extends('layouts.main')
@section('title', 'Add Sales')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Sales</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('online-orders') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="card border-0">
                        <div class="card-body pb-0">
                            <div class="table-responsive no-pagination mb-3">
                                <table class="table datanew">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Qty</th>
                                            <th>Purchase Price($)</th>
                                            <th>Discount($)</th>
                                            <th>Tax(%)</th>
                                            <th>Tax Amount($)</th>
                                            <th>Unit Cost($)</th>
                                            <th>Total Cost(%)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Customer Name<span class="text-danger ms-1">*</span></label>
                                        <div class="row">
                                            <div class="col-lg-10 col-sm-10 col-10">
                                                <select class="select" name="customer_name">
                                                    <option>Select</option>
                                                    <option>Carl Evans</option>
                                                    <option>Minerva Rameriz</option>
                                                    <option>Robert Lamon</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-2 col-sm-2 col-2 ps-0">
                                                <div class="add-icon">
                                                    <a href="#" class="bg-dark text-white p-2 rounded" data-bs-toggle="modal" data-bs-target="#add_customer"><i data-feather="plus-circle" class="plus"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Date<span class="text-danger ms-1">*</span></label>
                                        <div class="input-groupicon calender-input">
                                            <i data-feather="calendar" class="info-img"></i>
                                            <input type="text" class="datetimepicker form-control" placeholder="Choose" name="date" value="{{ old('date') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Supplier<span class="text-danger ms-1">*</span></label>
                                        <select class="select" name="supplier">
                                            <option>Select</option>
                                            <option>Apex Computers</option>
                                            <option>Beats Headphones</option>
                                            <option>Dazzle Shoes</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                        <div class="input-groupicon select-code">
                                            <input type="text" class="form-control" placeholder="Please type product code and select" name="product" value="{{ old('product') }}">
                                            <div class="addonset">
                                                <img src="{{ asset('build/assets/img/icons/qrcode-scan.svg') }}" alt="img">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 ms-auto">
                                    <div class="total-order w-100 max-widthauto m-auto mb-4">
                                        <ul class="border-1 rounded-2">
                                            <li class="border-bottom">
                                                <h4 class="border-end">Order Tax</h4>
                                                <h5>$ 0.00</h5>
                                            </li>
                                            <li class="border-bottom">
                                                <h4 class="border-end">Discount</h4>
                                                <h5>$ 0.00</h5>
                                            </li>
                                            <li class="border-bottom">
                                                <h4 class="border-end">Shipping</h4>
                                                <h5>$ 0.00</h5>
                                            </li>
                                            <li class="border-bottom">
                                                <h4 class="border-end">Grand Total</h4>
                                                <h5>$ 0.00</h5>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Order Tax<span class="text-danger ms-1">*</span></label>
                                        <div class="input-groupicon select-code">
                                            <input type="text" class="form-control p-2" name="order_tax" value="{{ old('order_tax') }}">
                                        </div>

                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Discount<span class="text-danger ms-1">*</span></label>
                                        <div class="input-groupicon select-code">
                                            <input type="text" class="form-control p-2" name="discount" value="{{ old('discount') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Shipping<span class="text-danger ms-1">*</span></label>
                                        <div class="input-groupicon select-code">
                                            <input type="text" class="form-control p-2" name="shipping" value="{{ old('shipping') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-12">
                                    <div class="mb-3 mb-5">
                                        <label class="form-label">Status<span class="text-danger ms-1">*</span></label>
                                        <select class="select" name="status">
                                            <option>Select</option>
                                            <option>Completed</option>
                                            <option>Inprogress</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('online-orders') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

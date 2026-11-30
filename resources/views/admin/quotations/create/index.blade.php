@extends('layouts.main')
@section('title', 'Add Quotation')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Quotation</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('quotations') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="mb-3 add-product">
                                <label class="form-label">Customer Name<span class="text-danger ms-1">*</span></label>
                                <div class="row">
                                    <div class="col-lg-10 col-sm-10 col-10">
                                        <select class="select" name="customer_name">
                                            <option>Select</option>
                                            <option>Carl Evans</option>
                                            <option>Minerva Rameriz</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-sm-2 col-2 p-0">
                                        <div class="add-icon tab">
                                            <a class="bg-dark text-white p-2 rounded"><img src="{{ asset('build/assets/img/icons/plus1.svg') }}" alt="img">
                                            </a>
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
                                    <input type="text" class="datetimepicker form-control" placeholder="Choose" name="date" value="{{ old('date') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Reference<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="reference" value="{{ old('reference') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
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
                        <div class="col-lg-12">
                            <div class="modal-body-table">
                                <div class="table-responsive">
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
                                            <tr style="background: #ffffff;">
                                                <td class="p-5">

                                                </td>
                                                <td class="p-5">

                                                </td>
                                                <td class="p-5">

                                                </td>
                                                <td class="p-5">

                                                </td>
                                                <td class="p-5">

                                                </td>
                                                <td class="p-5">

                                                </td>
                                                <td class="p-5">

                                                </td>
                                                <td class="p-5">

                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">Order Tax<span class="text-danger ms-1">*</span></label>
                                    <input type="text" class="form-control" name="order_tax" value="{{ old('order_tax') }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">Discount<span class="text-danger ms-1">*</span></label>
                                    <input type="text" class="form-control" name="discount" value="{{ old('discount') }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">Shipping<span class="text-danger ms-1">*</span></label>
                                    <input type="text" class="form-control" name="shipping" value="{{ old('shipping') }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="mb-3">
                                    <label class="form-label">Status<span class="text-danger ms-1">*</span></label>
                                    <select class="select" name="status">
                                        <option>Select</option>
                                        <option>Sent</option>
                                        <option>Completed</option>
                                        <option>Inprogress</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3 summer-description-box">
                            <label class="form-label">Description</label>
                            <div class="editor pages-editor"></div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('quotations') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

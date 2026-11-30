@extends('layouts.main')
@section('title', 'Add Purchase')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Purchase</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('purchases') }}" method="POST" class="add-product-form">
            @csrf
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
                                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add_customer"><i data-feather="plus-circle" class="feather-plus-circles"></i></a>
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
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="dd/mm/yyyy" name="date" value="{{ old('date') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-12">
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
                                <input type="text" class="form-control" placeholder="Search Product" name="product" value="{{ old('product') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="modal-body-table mt-3">
                                <div class="table-responsive">
                                    <table class="table datatable rounded-1">
                                        <thead>
                                            <tr>
                                                <th class="bg-secondary-transparent p-3">Product</th>
                                                <th class="bg-secondary-transparent p-3">Qty</th>
                                                <th class="bg-secondary-transparent p-3">Purchase Price($)</th>
                                                <th class="bg-secondary-transparent p-3">Discount($)</th>
                                                <th class="bg-secondary-transparent p-3">Tax(%)</th>
                                                <th class="bg-secondary-transparent p-3">Tax Amount($)</th>
                                                <th class="bg-secondary-transparent p-3">Unit Cost($)</th>
                                                <th class="bg-secondary-transparent p-3">Total Cost(%)</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr>
                                                <td class="p-0"></td>
                                                <td class="p-0"></td>
                                                <td class="p-0"></td>
                                                <td class="p-0"></td>
                                                <td class="p-0"></td>
                                                <td class="p-0"></td>
                                                <td class="p-0"></td>
                                                <td class="p-0"></td>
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
                                        <option>Received</option>
                                        <option>Pending</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 mt-3">
                        <div class="mb-3 summer-description-box">
                            <label class="form-label">Description</label>
                            <div class="editor pages-editor"></div>
                            <p class="mt-1">Maximum 60 Words</p>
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

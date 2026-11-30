@extends('layouts.main')
@section('title', 'Edit Sales Return')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Sales Return</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('sales-returns/' . ($sales_return->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="card border-0">
                        <div class="card-body pb-0">
                            <div class="row">
                                <div class="col-lg-4 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Customer Name<span class="text-danger ms-1">*</span></label>
                                        <div class="row">
                                            <div class="col-lg-10 col-sm-10 col-10">
                                                <select class="select" name="customer_name">
                                                    <option>Thomas</option>
                                                    <option>Benjamin</option>
                                                    <option>Bruklin</option>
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
                                            <input type="text" class="datetimepicker form-control" placeholder="Choose" name="date" value="{{ old('date', $sales_return->date ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Reference<span class="text-danger ms-1">*</span></label>
                                        <input type="text" class="form-control" name="reference" value="{{ old('reference', $sales_return->reference ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-lg-12 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                        <div class="input-groupicon select-code">
                                            <input type="text" class="form-control" placeholder="Please type product code and select" name="product" value="{{ old('product', $sales_return->product ?? '') }}">
                                            <div class="addonset">
                                                <img src="{{ asset('build/assets/img/icons/qrcode-scan.svg') }}" alt="img">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive no-pagination mb-3">
                                <table class="table  datanew">
                                    <thead>
                                        <tr>
                                            <th>Product Name</th>
                                            <th>Net Unit Price($)    </th>
                                            <th>Stock</th>
                                            <th>QTY    </th>
                                            <th>Discount($)    </th>
                                            <th>Tax %</th>
                                            <th>Subtotal ($)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="javascript:void(0);" class="avatar avatar-md me-2">
                                                        <img src="{{ asset('build/assets/img/products/product6.jpg') }}" alt="product">
                                                    </a>
                                                    <a href="javascript:void(0);">Apple Earpods</a>
                                                </div>
                                            </td>
                                            <td>300</td>
                                            <td>400</td>
                                            <td>500</td>
                                            <td>100</td>
                                            <td>50</td>
                                            <td>300</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="javascript:void(0);" class="avatar avatar-md me-2">
                                                        <img src="{{ asset('build/assets/img/products/product7.jpg') }}" alt="product">
                                                    </a>
                                                    <a href="javascript:void(0);">Apple Earpods</a>
                                                </div>
                                            </td>
                                            <td>150</td>
                                            <td>500</td>
                                            <td>300</td>
                                            <td>100</td>
                                            <td>50</td>
                                            <td>300</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row">
                                <div class="col-lg-6 ms-auto">
                                    <div class="total-order w-100 max-widthauto m-auto mb-4">
                                        <ul class="rounded-1 border-1">
                                            <li class="border-0 border-bottom">
                                                <h4 class="border-end">Order Tax</h4>
                                                <h5>$ 0.00</h5>
                                            </li>
                                            <li class="border-0 border-bottom">
                                                <h4 class="border-end">Discount</h4>
                                                <h5>$ 0.00</h5>
                                            </li>
                                            <li class="border-0 border-bottom">
                                                <h4 class="border-end">Shipping</h4>
                                                <h5>$ 0.00</h5>
                                            </li>
                                            <li class="border-0 border-bottom">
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
                                            <input type="text" class="form-control p-2" name="order_tax" value="{{ old('order_tax', $sales_return->order_tax ?? '') }}">
                                        </div>

                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Discount<span class="text-danger ms-1">*</span></label>
                                        <div class="input-groupicon select-code">
                                            <input type="text" class="form-control p-2" name="discount" value="{{ old('discount', $sales_return->discount ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Shipping<span class="text-danger ms-1">*</span></label>
                                        <div class="input-groupicon select-code">
                                            <input type="text" class="form-control p-2" name="shipping" value="{{ old('shipping', $sales_return->shipping ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-12">
                                    <div class="mb-3 mb-5">
                                        <label class="form-label">Status<span class="text-danger ms-1">*</span></label>
                                        <select class="select" name="status">
                                            <option>Select</option>
                                            <option>Pending</option>
                                            <option>Received</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('sales-returns') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

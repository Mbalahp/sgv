@extends('layouts.main')
@section('title', 'Edit Purchase Return')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Purchase Return</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('purchase-returns/' . ($purchase_return->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Supplier Name<span class="text-danger ms-1">*</span></label>
                                <div class="row">
                                    <div class="col-lg-10 col-sm-10 col-10">
                                        <select class="select" name="supplier_name">
                                            <option>Electro Mart</option>
                                            <option>Modern Automobile</option>
                                            <option>AIM Infotech</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-sm-2 col-2 ps-0">
                                        <div class="add-icon">
                                            <a href="#" class="choose-add" data-bs-toggle="modal" data-bs-target="#add_customer"><i data-feather="plus-circle" class="plus"></i></a>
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
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="24 Dec 2024" name="date" value="{{ old('date', $purchase_return->date ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="mb-3">
                            <label class="form-label">Supplier<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="supplier">
                                <option>Electro Mart</option>
                                <option>Quantum Gadgets    </option>
                                <option>Prime Bazaar</option>
                            </select>
                        </div>
                    </div>
                        <div class="col-lg-12 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                <div class="input-groupicon select-code">
                                    <input type="text" placeholder="Search Product" class="form-control p-2" name="product" value="{{ old('product', $purchase_return->product ?? '') }}">
                                    <div class="addonset">
                                        <img src="{{ asset('build/assets/img/icons/qrcode-scan.svg') }}" alt="img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body-table mt-3 mb-1">
                        <div class="table-responsive no-pagination">
                            <table class="table  datanew">
                                <thead>
                                    <tr>
                                        <th class="bg-secondary-transparent p-3">Image</th>
                                        <th>Date</th>
                                        <th>Supplier</th>
                                        <th>Reference</th>
                                        <th>Status</th>
                                        <th>Total ($)</th>
                                        <th>Paid ($)</th>
                                        <th>Due ($)</th>
                                        <th>Payment Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <a class="avatar avatar-md me-2">
                                                <img src="{{ asset('build/assets/img/products/stock-img-01.png') }}" alt="product">
                                            </a>
                                        </td>
                                        <td>24 Dec 2024</td>
                                        <td>Electro Mart</td>
                                        <td>PT001</td>
                                        <td><span class="badges status-badge fs-10 p-1 px-2 rounded-1">Received</span></td>
                                        <td>$1000</td>
                                        <td>$1000</td>
                                        <td>$600</td>
                                        <td><span class="p-1 pe-2 rounded-1 text-success bg-success-transparent fs-10"><i class="ti ti-point-filled me-1 fs-11"></i>Paid</span></td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 ms-auto">
                            <div class="total-order m-2 mb-3 ms-auto">
                                <ul class="border-1 rounded-1">
                                    <li class="border-0 border-bottom">
                                        <h4 class="border-0 text-gray-9">Order Tax</h4>
                                        <h5 class="text-gray-9">$ 0.00</h5>
                                    </li>
                                    <li class="border-0 border-bottom">
                                        <h4 class="border-0 text-gray-9">Discount</h4>
                                        <h5 class="text-gray-9">$ 0.00</h5>
                                    </li>
                                    <li class="border-0 border-bottom">
                                        <h4 class="border-0 text-gray-9">Shipping</h4>
                                        <h5 class="text-gray-9">$ 0.00</h5>
                                    </li>
                                    <li class="total border-0 border-bottom">
                                        <h4 class="border-0 text-gray-9">Grand Total</h4>
                                        <h5 class="text-gray-9">$ 0.00</h5>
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
                                    <input type="text" class="form-control p-2" name="order_tax" value="{{ old('order_tax', $purchase_return->order_tax ?? '') }}">
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Discount<span class="text-danger ms-1">*</span></label>
                                <div class="input-groupicon select-code">
                                    <input type="text" class="form-control p-2" name="discount" value="{{ old('discount', $purchase_return->discount ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Shipping<span class="text-danger ms-1">*</span></label>
                                <div class="input-groupicon select-code">
                                    <input type="text" class="form-control p-2" name="shipping" value="{{ old('shipping', $purchase_return->shipping ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Status<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="status">
                                    <option>Received</option>
                                    <option>Pending</option>
                                    <option>Received</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="summer-description-box">
                                <label class="form-label">Description</label>
                                <div class="editor2 pages-editor"></div>
                                <p class="mt-1">Maximum 60 Words</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('purchase-returns') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

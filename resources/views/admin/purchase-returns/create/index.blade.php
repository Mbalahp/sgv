@extends('layouts.main')
@section('title', 'Add Purchase Return')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Purchase Return</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('purchase-returns') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Supplier Name<span class="text-danger ms-1">*</span></label>
                                <div class="row">
                                    <div class="col-lg-10 col-sm-10 col-10">
                                        <select class="select" name="supplier_name">
                                            <option>Select</option>
                                            <option>Electro Mart</option>
                                            <option>Quantum Gadgets    </option>
                                            <option>Prime Bazaar</option>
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
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="dd/mm/yyyy" name="date" value="{{ old('date') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Reference<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="reference" value="{{ old('reference') }}">
                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-6 col-12">
                            <div class="mb-3">
                                <label class="form-label">Product<span class="text-danger ms-1">*</span></label>
                                <div class="input-groupicon select-code">
                                    <input type="text" placeholder="Search Product" class="form-control p-2" name="product" value="{{ old('product') }}">
                                    <div class="addonset">
                                        <img src="{{ asset('build/assets/img/icons/qrcode-scan.svg') }}" alt="img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body-table mt-3">
                    <div class="table-responsive no-pagination">
                        <table class="table datanew bg-light-9 p-3">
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
                            </tbody>
                        </table>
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
                            <div class="mb-3">
                                <label class="form-label">Status<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="status">
                                    <option>Select</option>
                                    <option>Pending</option>
                                    <option>Received</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 summer-description-box">
                                <label class="form-label">Description</label>
                                <div class="editor pages-editor">Type your message</div>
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

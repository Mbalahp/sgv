@extends('layouts.main')
@section('title', 'Add Coupon')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Coupon</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('coupons') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Coupon Name<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="coupon_name" value="{{ old('coupon_name') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Coupon Code<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="coupon_code" value="{{ old('coupon_code') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Type<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="type">
                                    <option>Choose Type</option>
                                    <option>Fixed</option>
                                    <option>Percentage</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Discount<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="discount" value="{{ old('discount') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label"> Limit<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="limit" value="{{ old('limit') }}">
                                <span class="unlimited-text fs-12">Enter 0 for Unlimited</span>
                            </div>

                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Start Date<span class="text-danger ms-1">*</span></label>

                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="dd/mm/yyy"  name="start_date" value="{{ old('start_date') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">End Date<span class="text-danger ms-1">*</span></label>

                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="dd/mm/yyy"  name="end_date" value="{{ old('end_date') }}">
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 mb-3">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center mb-2">
                                <span class="status-label">Product<span class="text-danger ms-1">*</span></span>
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" id="user4" class="check">
                                    <label for="user4" class="checktoggle mb-0 me-1"></label>
                                    <span class="customer-toggle">Once Per Customer</span>
                                </div>
                            </div>
                            <select class="select" name="campo">
                                <option>Select</option>
                                <option>Nike Jordan</option>
                                <option>Amazon Echo Dot</option>
                            </select>
                        </div>

                        <div class="mb-3 summer-description-box">
                            <label class="form-label">Description</label>
                            <div class="editor2 pages-editor"></div>
                            <p>Maximum 60 Words</p>
                        </div>


                        <div class="m-0">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user2" class="check" checked>
                                <label for="user2" class="checktoggle">    </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('coupons') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

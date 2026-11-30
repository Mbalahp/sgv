@extends('layouts.main')
@section('title', 'Edit Discount')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Discount</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('discounts/' . ($discount->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label">Discount Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="discount_name" value="{{ old('discount_name', $discount->discount_name ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label">Discount Plan <span class="text-danger">*</span></label>
                                <select class="select" name="discount_plan">
                                    <option>Select</option>
                                    <option>Standard</option>
                                    <option>Membership</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label">Applicable For <span class="text-danger">*</span></label>
                                <select class="select" name="applicable_for">
                                    <option>Select</option>
                                    <option>All Products</option>
                                    <option>Specific Products</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label">Valid From  <span class="text-danger">*</span></label>

                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="dd/mm/yyyy" name="valid_from" value="{{ old('valid_from', $discount->valid_from ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label">Valid Till  <span class="text-danger">*</span></label>

                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="dd/mm/yyyy" name="valid_till" value="{{ old('valid_till', $discount->valid_till ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                                <select class="select" name="discount_type">
                                    <option>Select</option>
                                    <option selected>Percentage</option>
                                    <option>Flat</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div>
                                <label class="form-label">Valid on Following Days <span class="text-danger">*</span></label>
                                <div class="d-flex align-items-center flex-wrap row-gap-3">
                                    <div class="form-check form-check-md d-flex align-items-center me-3">
                                        <input class="form-check-input" type="checkbox" value="" id="checkebox-md7" checked="">
                                        <label class="form-check-label" for="checkebox-md7">
                                            Monday
                                        </label>
                                    </div>
                                    <div class="form-check form-check-md d-flex align-items-center me-3">
                                        <input class="form-check-input" type="checkbox" value="" id="checkebox-md8">
                                        <label class="form-check-label" for="checkebox-md8">
                                            Tuesday
                                        </label>
                                    </div>
                                    <div class="form-check form-check-md d-flex align-items-center me-3">
                                        <input class="form-check-input" type="checkbox" value="" id="checkebox-md9">
                                        <label class="form-check-label" for="checkebox-md9">
                                            Wednesday
                                        </label>
                                    </div>
                                    <div class="form-check form-check-md d-flex align-items-center me-3">
                                        <input class="form-check-input" type="checkbox" value="" id="checkebox-md10">
                                        <label class="form-check-label" for="checkebox-md10">
                                            Thursday
                                        </label>
                                    </div>
                                    <div class="form-check form-check-md d-flex align-items-center me-3">
                                        <input class="form-check-input" type="checkbox" value="" id="checkebox-md11">
                                        <label class="form-check-label" for="checkebox-md11">
                                            Friday
                                        </label>
                                    </div>
                                    <div class="form-check form-check-md d-flex align-items-center me-3">
                                        <input class="form-check-input" type="checkbox" value="" id="checkebox-md12">
                                        <label class="form-check-label" for="checkebox-md12">
                                            Saturday
                                        </label>
                                    </div>
                                    <div class="form-check form-check-md d-flex align-items-center">
                                        <input class="form-check-input" type="checkbox" value="" id="checkebox-md13">
                                        <label class="form-check-label" for="checkebox-md13">
                                            Sunday
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('discounts') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

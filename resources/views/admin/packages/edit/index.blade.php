@extends('layouts.main')
@section('title', 'Edit Plan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/css/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Plan</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('packages/' . ($package->id ?? 1)) }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                <div class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    <img src="{{ asset('build/assets/img/profiles/avatar-30.jpg') }}" alt="img" class="rounded-circle">
                                </div>
                                <div class="profile-upload">
                                    <div class="mb-2">
                                        <h6 class="mb-1">Upload Profile Image</h6>
                                        <p class="fs-12">Image should be below 4 mb</p>
                                    </div>
                                    <div class="profile-uploader d-flex align-items-center">
                                        <div class="drag-upload-btn btn btn-sm btn-primary me-2">
                                            Upload
                                            <input type="file" class="form-control image-sign" multiple="">
                                        </div>
                                        <a href="javascript:void(0);" class="btn btn-secondary btn-sm">Cancel</a>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 ">
                                <label class="form-label">Plan Name<span class="text-danger"> *</span></label>
                                <select class="select" name="plan_name">
                                    <option>Select</option>
                                    <option>Advanced</option>
                                    <option>Basic</option>
                                    <option>Enterprise</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 ">
                                <label class="form-label">Plan Type<span class="text-danger"> *</span></label>
                                <select class="select" name="plan_type">
                                    <option>Select</option>
                                    <option>Monthly</option>
                                    <option>Yearly</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 ">
                                <label class="form-label">Plan Position<span class="text-danger"> *</span></label>
                                <select class="select" name="plan_position">
                                    <option>Select</option>
                                    <option>1</option>
                                    <option>2</option>
                                    <option>3</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 ">
                                <label class="form-label">Plan Currency<span class="text-danger"> *</span></label>
                                <select class="select" name="plan_currency">
                                    <option>Select</option>
                                    <option>USD</option>
                                    <option>EURO</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label">Plan Currency<span class="text-danger"> *</span></label>
                                    <span class="text-primary"><i class="fa-solid fa-circle-exclamation me-2"></i>Set 0 for free</span>
                                </div>
                                <select class="select" name="plan_currency_2">
                                    <option>Select</option>
                                    <option>Fixed</option>
                                    <option>Percentage</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3 ">
                                <label class="form-label">Discount Type<span class="text-danger"> *</span></label>
                                <div class="pass-group">
                                    <select class="select" name="discount_type">
                                        <option>Select</option>
                                        <option>Fixed</option>
                                        <option>Percentage</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3 ">
                                <label class="form-label">Discount<span class="text-danger"> *</span></label>
                                <div class="pass-group">
                                    <input type="text" class="form-control" name="discount" value="{{ old('discount', $package->discount ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label class="form-label">Limitations Invoices</label>
                                <input type="text" class="form-control" name="limitations_invoices" value="{{ old('limitations_invoices', $package->limitations_invoices ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label class="form-label">Max Customers</label>
                                <input type="text" class="form-control" name="max_customers" value="{{ old('max_customers', $package->max_customers ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label class="form-label">Product</label>
                                <input type="text" class="form-control" name="product" value="{{ old('product', $package->product ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="mb-3">
                                <label class="form-label">Supplier</label>
                                <input type="text" class="form-control" name="supplier" value="{{ old('supplier', $package->supplier ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6>Plan Modules</h6>
                                <div class="form-check d-flex align-items-center">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Select All
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Employees
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Invoices
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Reports
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Contacts
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Clients
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Estimates
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Goals
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Deals
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Projects
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Payments
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Assets
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Leads
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Tickets
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Taxes
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Activities
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-check d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 text-dark fw-medium">
                                        <input class="form-check-input" type="checkbox">
                                        Pipelines
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <label class="form-check-label mt-0 me-2 text-dark fw-medium">
                                        Access Trial
                                        </label>
                                    <div class="form-check form-switch me-2">
                                        <input class="form-check-input me-2" type="checkbox" role="switch">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row align-items-center gx-3">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="flex-fill">
                                        <label class="form-label">Trial Days</label>
                                        <input type="text" class="form-control" name="trial_days" value="{{ old('trial_days', $package->trial_days ?? '') }}">
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="d-block align-items-center ms-3">
                                    <label class="form-check-label mt-0 me-2  text-dark">
                                        Is Recommended
                                    </label>
                                    <div class="form-check form-switch me-2">
                                        <input class="form-check-input me-2" type="checkbox" role="switch">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="mb-3 ">
                                    <label class="form-label">Status<span class="text-danger"> *</span></label>
                                    <select class="select" name="status">
                                        <option>Select</option>
                                        <option>Active</option>
                                        <option>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control"  name="description">{{ old('description', $package->description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('packages') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
    <script src="{{ asset('build/assets/js/tagsinput.js') }}"></script>
@endpush

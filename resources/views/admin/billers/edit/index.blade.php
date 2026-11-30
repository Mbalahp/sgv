@extends('layouts.main')
@section('title', 'Edit Biller')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/intltelinput/css/intlTelInput.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/intltelinput/css/demo.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Biller</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('billers/' . ($biller->id ?? 1)) }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="new-employee-field">
                        <div class="profile-pic-upload image-field">
                            <div class="profile-pic p-2">
                                <img src="{{ asset('build/assets/img/users/user-46.png') }}" class="object-fit-cover h-100 rounded-1" alt="user">
                                <button type="button" class="close rounded-1">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="mb-3">
                                <div class="image-upload mb-0">
                                    <input type="file">
                                    <div class="image-uploads">
                                        <h4>Change Image</h4>
                                    </div>
                                </div>
                                <p class="mt-2">JPEG, PNG up to 2 MB</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">First Name<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="first_name" value="{{ old('first_name', $biller->first_name ?? '') }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Last Name<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="last_name" value="{{ old('last_name', $biller->last_name ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Company Name<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="company_name" value="{{ old('company_name', $biller->company_name ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                            <input type="email" class="form-control" name="email" value="{{ old('email', $biller->email ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Phone<span class="text-danger ms-1">*</span></label>
                            <input type="tel" class="form-control" name="phone" value="{{ old('phone', $biller->phone ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Address<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="address" value="{{ old('address', $biller->address ?? '') }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">City<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="city">
                                <option>Select</option>
                                <option selected>Los Angles</option>
                                <option>New York City</option>
                                <option>Houston</option>
                            </select>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">State<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="state">
                                <option>Select</option>
                                <option selected>California</option>
                                <option>New York</option>
                                <option>Texas</option>
                            </select>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Country<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="country">
                                <option>Select</option>
                                <option selected>United States</option>
                                <option>Canada</option>
                                <option>Germany</option>
                            </select>
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Postal Code<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="postal_code" value="{{ old('postal_code', $biller->postal_code ?? '') }}">
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user2" class="check" checked="">
                                <label for="user2" class="checktoggle">    </label>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('billers') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/intltelinput/js/intlTelInput.js') }}"></script>
@endpush

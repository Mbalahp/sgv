@extends('layouts.main')
@section('title', 'Add User')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add User</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('users') }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="new-employee-field">

                                <div class="profile-pic-upload mb-2">
                                    <div class="profile-pic">
                                        <span><i data-feather="plus-circle" class="plus-down-add"></i>Add Image</span>
                                    </div>
                                    <div class="mb-0">
                                        <div class="image-upload mb-0">
                                            <input type="file">
                                            <div class="image-uploads">
                                                <h4>Upload Image</h4>
                                            </div>
                                        </div>
                                        <p class="fs-13 mt-2">JPEG, PNG up to 2 MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">User<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="user" value="{{ old('user') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Role<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="role">
                                    <option>Select</option>
                                    <option>Admin</option>
                                    <option>Manager</option>
                                    <option>Salesman</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Phone<span class="text-danger ms-1">*</span></label>
                                <input type="tel" class="form-control" name="phone" value="{{ old('phone') }}">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Password<span class="text-danger ms-1">*</span></label>
                                <div class="pass-group">
                                    <input type="password" class="pass-input form-control" name="password">
                                    <i class="ti ti-eye-off toggle-password"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Confirm Password<span class="text-danger ms-1">*</span></label>
                                <div class="pass-group">
                                    <input type="password" class="pass-inputa form-control" name="confirm_password">
                                    <i class="ti ti-eye-off toggle-passworda"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user1" class="check" checked="">
                                <label for="user1" class="checktoggle">    </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('users') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

@extends('layouts.main')
@section('title', 'Edit Contact')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/intltelinput/css/intlTelInput.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/intltelinput/css/demo.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Contact</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('contacts/' . ($contact->id ?? 1)) }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="new-employee-field">
                        <div class="profile-pic-upload image-field">
                            <div class="profile-pic p-2">
                                <img src="{{ asset('build/assets/img/users/user-41.jpg') }}" class="object-fit-cover h-100 rounded-1" alt="user">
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
                            <input type="text" class="form-control" name="first_name" value="{{ old('first_name', $contact->first_name ?? '') }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Last Name<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="last_name" value="{{ old('last_name', $contact->last_name ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Email<span class="text-danger ms-1">*</span></label>
                            <input type="email" class="form-control" name="email" value="{{ old('email', $contact->email ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Phone<span class="text-danger ms-1">*</span></label>
                            <input type="tel" class="form-control" name="phone" value="{{ old('phone', $contact->phone ?? '') }}">
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Contact Type <span class="text-danger">*</span></label>
                                <select class="select" name="contact_type">
                                    <option>Select</option>
                                    <option selected>Admin</option>
                                    <option>Salesman</option>
                                </select>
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
                    <a href="{{ url('contacts') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/intltelinput/js/intlTelInput.js') }}"></script>
@endpush

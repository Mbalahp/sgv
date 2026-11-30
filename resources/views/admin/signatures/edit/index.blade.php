@extends('layouts.main')
@section('title', 'Edit Signature')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Signature</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('signatures/' . ($signature->id ?? 1)) }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row new-employee-field">
                        <div class="col-lg-12">
                            <div class="profile-pic-upload flex-wrap row-gap-3">
                                <div class="profile-pic me-3 border-0">
                                    <span><img src="{{ asset('build/assets/img/users/user-06.jpg') }}" alt="Img" class="rounded"></span>
                                </div>
                                <div class="mb-0">
                                    <div class="image-upload mb-0">
                                        <input type="file">
                                        <div class="image-uploads">
                                            <h4>Change Image</h4>
                                        </div>
                                    </div>
                                    <p class="mt-2">Image format should be png and jpg</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <div class="custom-control custom-checkbox">
                                    <label class="checkboxs ps-4 mb-0 pb-0 line-height-1">
                                        <input type="checkbox" class="form-control">
                                        <span class="checkmarks"></span>Mark as Default
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Signature Name<span> *</span></label>
                                <input type="text" class="form-control" name="signature_name" value="{{ old('signature_name', $signature->signature_name ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user3" class="check" checked="">
                                <label for="user3" class="checktoggle"></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('signatures') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

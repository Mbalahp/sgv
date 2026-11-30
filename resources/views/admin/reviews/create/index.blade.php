@extends('layouts.main')
@section('title', 'Add Review')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/css/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Review</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('reviews') }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="new-employee-field">
                        <div class="profile-pic-upload">
                            <div class="profile-pic">
                                <span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>
                            </div>
                            <div class="mb-3">
                                <div class="image-upload mb-0">
                                    <input type="file">
                                    <div class="image-uploads">
                                        <h4>Upload Image</h4>
                                    </div>
                                    <p class="mb-0 mt-1 fs-13">JPEG, PNG up to 2 MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="mb-3">
                            <label class="form-label">Author <i class="text-danger ms-1">*</i></label>
                            <input type="text" class="form-control" name="author" value="{{ old('author') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Product <i class="text-danger ms-1">*</i></label>
                            <input type="text" class="form-control" name="product" value="{{ old('product') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ratings <i class="text-danger ms-1">*</i></label>
                            <div class="d-flex align-items-center">
                                <span><i class="ti ti-star-filled text-light-transparent"></i></span>
                                <span><i class="ti ti-star-filled text-light-transparent"></i></span>
                                <span><i class="ti ti-star-filled text-light-transparent"></i></span>
                                <span><i class="ti ti-star-filled text-light-transparent"></i></span>
                                <span><i class="ti ti-star-filled text-light-transparent"></i></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Review <i class="text-danger ms-1">*</i></label>
                            <textarea class="form-control" name="review">{{ old('review') }}</textarea>
                        </div>

                        <div class="d-flex align-items-center justify-content-between">
                            <label class="form-label">Status</label>
                            <label class="switch">
                                <input type="checkbox" checked>
                                <span class="slider round"></span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('reviews') }}" class="btn btn-secondary">Cancelar</a>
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

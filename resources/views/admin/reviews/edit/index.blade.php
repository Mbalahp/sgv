@extends('layouts.main')
@section('title', 'Edit Review')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/css/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Review</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('reviews/' . ($review->id ?? 1)) }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="new-employee-field">
                        <div class="profile-pic-upload">
                            <div class="profile-pic edit-review people-profile-pic p-2 border rounded">
                                <img src="{{ asset('build/assets/img/users/user-08.jpg') }}" alt="Img">
                                <a href="javascript:void(0);"><i data-feather="x-square" class="x-square-add"></i></a>
                            </div>
                            <div class="mb-3">
                                <div class="image-upload mb-0">
                                    <input type="file">
                                    <div class="image-uploads">
                                        <h4>Change Image</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author <i class="text-danger ms-1">*</i></label>
                        <input type="text" class="form-control" name="author" value="{{ old('author', $review->author ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product <i class="text-danger ms-1">*</i></label>
                        <input type="text" class="form-control" name="product" value="{{ old('product', $review->product ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ratings <i class="text-danger ms-1">*</i></label>
                        <div class="d-flex align-items-center">
                            <span><i class="ti ti-star-filled text-warning me-1"></i></span>
                            <span><i class="ti ti-star-filled text-warning me-1"></i></span>
                            <span><i class="ti ti-star-filled text-warning me-1"></i></span>
                            <span><i class="ti ti-star-filled text-warning me-1"></i></span>
                            <span><i class="ti ti-star-filled text-warning me-1"></i></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Review <i class="text-danger ms-1">*</i></label>
                        <textarea class="form-control" name="review">{{ old('review', $review->review ?? '') }}</textarea>
                    </div>

                    <div class="d-flex align-items-center justify-content-between">
                        <label class="form-label">Status</label>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider round"></span>
                        </label>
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

@extends('layouts.main')
@section('title', 'Add Testimonial')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Testimonial</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('testimonials') }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="new-employee-field">
                            <div class="profile-pic-upload flex-wrap">
                                <div class="profile-pic">
                                    <span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>
                                </div>
                                <div class="mb-3 mt-3">
                                    <div class="image-upload mb-0">
                                        <input type="file">
                                        <div class="image-uploads">
                                            <h4>Upload Image</h4>
                                        </div>
                                    </div>
                                    <p class="mt-2">JPEG, PNG up to 2 MB</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Author <span class="text-danger ms-1">*</span></label>
                                <input type="email" class="form-control" name="author" value="{{ old('author') }}">
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Role <span class="text-danger ms-1">*</span></label>
                                <select class="select" name="role">
                                    <option>Select</option>
                                    <option>Manager</option>
                                    <option>Supervisor</option>
                                </select>
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label">Ratings <span class="text-danger ms-1">*</span></label>
                                <select class="select" name="ratings">
                                    <option>Select</option>
                                    <option>5 Star</option>
                                    <option>4 Star</option>
                                </select>
                            </div>
                        </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('testimonials') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

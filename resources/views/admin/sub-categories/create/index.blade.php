@extends('layouts.main')
@section('title', 'Add Sub Category')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Sub Category</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('sub-categories') }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <div class="add-image-upload">
                            <div class="add-image">
                                <span class="fw-normal"><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>
                            </div>
                            <div class="new-employee-field">
                                <div class="mb-0">
                                    <div class="image-upload mb-2">
                                        <input type="file">
                                        <div class="image-uploads">
                                            <h4 class="fs-13 fw-medium">Upload Image</h4>
                                        </div>
                                    </div>
                                    <span>JPEG, PNG up to 2 MB</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category<span class="text-danger ms-1">*</span></label>
                        <select class="select" name="category">
                            <option>Select</option>
                            <option>Computers</option>
                            <option>Shoe</option>
                            <option>Electronics</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sub Category<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="sub_category" value="{{ old('sub_category') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Code<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="category_code" value="{{ old('category_code') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description<span class="text-danger ms-1">*</span></label>
                        <textarea class="form-control" name="description">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="user2" class="check" checked="">
                            <label for="user2" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('sub-categories') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

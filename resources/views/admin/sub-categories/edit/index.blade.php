@extends('layouts.main')
@section('title', 'Edit Sub Category')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Sub Category</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('sub-categories/' . ($sub_category->id ?? 1)) }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <div class="add-image-upload">
                            <div class="add-image p-1 border-solid">

                                    <img src="{{ asset('build/assets/img/products/laptop.png') }}" alt="image">
                                    <a href="javascript:void(0);"><i data-feather="x" class="x-square-add image-close remove-product fs-12 text-white bg-danger rounded-1"></i></a>

                            </div>
                            <div class="new-employee-field">
                                <div class="mb-0">
                                    <div class="image-upload mb-2">
                                        <input type="file">
                                        <div class="image-uploads">
                                            <h4 class="fs-13 fw-medium">Change Image</h4>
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
                            <option selected>Computers</option>
                            <option>Shoe</option>
                            <option>Electronics</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sub Category<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="sub_category" value="{{ old('sub_category', $sub_category->sub_category ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Code<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="category_code" value="{{ old('category_code', $sub_category->category_code ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description<span class="text-danger ms-1">*</span></label>
                        <textarea class="form-control" name="description">{{ old('description', $sub_category->description ?? '') }}</textarea>
                    </div>
                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="user3" class="check" checked="">
                            <label for="user3" class="checktoggle"></label>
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

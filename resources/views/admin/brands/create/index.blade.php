@extends('layouts.main')
@section('title', 'Add Brand')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Brand</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('brands') }}" method="POST" class="add-product-form" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="profile-pic-upload mb-3">
                        <div class="profile-pic brand-pic">
                            <span><i data-feather="plus-circle" class="plus-down-add"></i> Add Image</span>
                        </div>
                        <div>
                            <div class="image-upload mb-0">
                                <input type="file">
                                <div class="image-uploads">
                                    <h4>Upload Image</h4>
                                </div>
                            </div>
                            <p class="mt-2">JPEG, PNG up to 2 MB</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Brand<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="brand" value="{{ old('brand') }}">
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
                    <a href="{{ url('brands') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

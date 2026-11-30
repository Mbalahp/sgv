@extends('layouts.main')
@section('title', 'Add Category')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Category</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('categories') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Category<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="category" value="{{ old('category') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Slug<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="category_slug" value="{{ old('category_slug') }}">
                    </div>
                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status<span class="text-danger ms-1">*</span></span>
                            <input type="checkbox" id="user2" class="check" checked="">
                            <label for="user2" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('categories') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.main')
@section('title', 'Edit Page')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Page</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('pages/' . ($page->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="title" value="{{ old('title', $page->title ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Slug <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="slug" value="{{ old('slug', $page->slug ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Keywords <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="keywords" value="{{ old('keywords', $page->keywords ?? '') }}">
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="4" name="description">{{ old('description', $page->description ?? '') }}</textarea>
                        </div>
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="users7" class="check" checked>
                            <label for="users7" class="checktoggle mb-0"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('pages') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

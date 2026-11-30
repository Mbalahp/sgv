@extends('layouts.main')
@section('title', 'Edit Country')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Country</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('countries/' . ($country->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3">
                            <label class="form-label">Country Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="country_name" value="{{ old('country_name', $country->country_name ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Country Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="country_code" value="{{ old('country_code', $country->country_code ?? '') }}">
                        </div>
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="users5" class="check" checked>
                            <label for="users5" class="checktoggle mb-0"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('countries') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

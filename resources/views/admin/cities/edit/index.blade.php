@extends('layouts.main')
@section('title', 'Edit City')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit City</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('cities/' . ($city->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3">
                            <label class="form-label">City Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="city_name" value="{{ old('city_name', $city->city_name ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">State Name <span class="text-danger">*</span></label>
                            <select class="select" name="state_name">
                                <option>Select</option>
                                <option selected>California</option>
                                <option>New York</option>
                                <option>Texas</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Country Name <span class="text-danger">*</span></label>
                            <select class="select" name="country_name">
                                <option>Select</option>
                                <option selected>United States</option>
                                <option>Canada</option>
                                <option>United Kingdom</option>
                            </select>
                        </div>
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="users6" class="check" checked>
                            <label for="users6" class="checktoggle mb-0"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('cities') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

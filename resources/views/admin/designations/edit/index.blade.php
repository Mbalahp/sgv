@extends('layouts.main')
@section('title', 'Edit Designation')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Designation</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('designations/' . ($designation->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Designation <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" name="designation" value="{{ old('designation', $designation->designation ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Department <span class="text-danger"> *</span></label>
                                <select class="select" name="department">
                                    <option>Select</option>
                                    <option selected>Sales</option>
                                    <option>Inventory</option>
                                    <option>Finance</option>
                                </select>
                            </div>
                        </div>
                        <div class="input-blocks m-0">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user6" class="check" checked>
                                <label for="user6" class="checktoggle">    </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('designations') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

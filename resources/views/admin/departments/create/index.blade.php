@extends('layouts.main')
@section('title', 'Add Department')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Department</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('departments') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Department <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control" name="department" value="{{ old('department') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">HOD <span class="text-danger"> *</span></label>
                                <select class="select" name="hod">
                                    <option>Choose Type</option>
                                    <option>Mitchum Daniel</option>
                                    <option>Susan Lopez</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 summer-description-box">
                                <label class="form-label">Description</label>
                                <div class="editor pages-editor"></div>
                            </div>
                        </div>
                        <div class="input-blocks m-0">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user5" class="check" checked>
                                <label for="user5" class="checktoggle">    </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('departments') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

@extends('layouts.main')
@section('title', 'Add Holiday')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Holiday</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('holidays') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Holiday <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="holiday" value="{{ old('holiday') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">From <span class="text-danger"> *</span></label>
                                <div class="input-addon-right position-relative">
                                    <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy" name="from" value="{{ old('from') }}">
                                    <span class="cus-icon"><i data-feather="calendar" class="feather-clock"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">To <span class="text-danger"> *</span></label>
                                <div class="input-addon-right position-relative">
                                    <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy" name="to" value="{{ old('to') }}">
                                    <span class="cus-icon"><i data-feather="calendar" class="feather-clock"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">No of Days</label>
                                <input type="text" class="form-control" name="no_of_days" value="{{ old('no_of_days') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="summer-description-box mb-3">
                                <label class="form-label">Description <span class="text-danger"> *</span></label>
                                <div class="editor pages-editor"></div>
                            </div>
                        </div>
                    </div>
                    <div class="m-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="user5" class="check" checked>
                            <label for="user5" class="checktoggle">    </label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('holidays') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

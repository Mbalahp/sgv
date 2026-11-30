@extends('layouts.main')
@section('title', 'Edit Holiday')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Holiday</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('holidays/' . ($holiday->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Holiday <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="holiday" value="{{ old('holiday', $holiday->holiday ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">From <span class="text-danger"> *</span></label>
                                <div class="input-addon-right position-relative">
                                    <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy" name="from" value="{{ old('from', $holiday->from ?? '') }}">
                                    <span class="cus-icon"><i data-feather="calendar" class="feather-clock"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">To <span class="text-danger"> *</span></label>
                                <div class="input-addon-right position-relative">
                                    <input type="text" class="form-control datetimepicker" placeholder="dd/mm/yyyy" name="to" value="{{ old('to', $holiday->to ?? '') }}">
                                    <span class="cus-icon"><i data-feather="calendar" class="feather-clock"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">No of Days</label>
                                <input type="text" class="form-control" name="no_of_days" value="{{ old('no_of_days', $holiday->no_of_days ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="summer-description-box mb-3">
                                <label class="form-label">Description <span class="text-danger"> *</span></label>
                                <div class="editor2 pages-editor"></div>
                            </div>
                        </div>
                    </div>
                    <div class="m-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="user6" class="check" value="First day of the new year" checked>
                            <label for="user6" class="checktoggle">    </label>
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

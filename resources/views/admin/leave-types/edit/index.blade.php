@extends('layouts.main')
@section('title', 'Edit Leave Type')
@section('page_class', 'd-flex flex-column')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Leave Type</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('leave-types/' . ($leave_type->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Leave Type <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="leave_type" value="{{ old('leave_type', $leave_type->leave_type ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Leave Quota <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="leave_quota" value="{{ old('leave_quota', $leave_type->leave_quota ?? '') }}">
                            </div>
                        </div>
                        <div class="mb-0">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user4" class="check" checked>
                                <label for="user4" class="checktoggle">    </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('leave-types') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.main')
@section('title', 'Edit Leave')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Leave</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('leaves/' . ($leave->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Employee <span class="text-danger">*</span></label>
                                <select class="select" name="employee">
                                    <option>Select</option>
                                    <option selected>Carl Evans</option>
                                    <option>Minerva Rameriz</option>
                                    <option>Robert Lamon</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Leave Type <span class="text-danger">*</span></label>
                                <select class="select" name="leave_type">
                                    <option>Select</option>
                                    <option selected>Sick Leave</option>
                                    <option>Casual Leave</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">From <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control datetimepicker" name="from" value="{{ old('from', $leave->from ?? '') }}">
                                            <span class="cus-icon"><i data-feather="calendar" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="form-label">To <span class="text-danger"> *</span></label>
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control datetimepicker" name="to" value="{{ old('to', $leave->to ?? '') }}">
                                            <span class="cus-icon"><i data-feather="calendar" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <div class="input-addon-right position-relative">
                                            <input type="text" class="form-control datetimepicker" value="24 Dec 2024">
                                            <span class="cus-icon"><i data-feather="calendar" class="feather-clock"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <select class="select">
                                            <option>Select</option>
                                            <option selected>Full Day</option>
                                            <option>Half Day</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="bg-light rounded p-3 pb-0">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">No of Days</label>
                                            <input type="text" class="form-control bg-light " readonly name="no_of_days" value="{{ old('no_of_days', $leave->no_of_days ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Remaining Leaves</label>
                                            <input type="text" class="form-control bg-light " readonly name="remaining_leaves" value="{{ old('remaining_leaves', $leave->remaining_leaves ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="summer-description-box mb-0">
                                <label class="form-label">Reason</label>
                                <div class="editor pages-editor"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('leaves') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

@extends('layouts.main')
@section('title', 'Edit Custom Fields')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Custom Fields</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('custom-fields/' . ($custom_field->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Custom Fields For <span> *</span></label>
                                <select class="select" name="custom_fields_for">
                                    <option>Expense</option>
                                    <option>Transaction</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Label <span> *</span></label>
                                <input type="text" class="form-control" name="label" value="{{ old('label', $custom_field->label ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Default Value <span> *</span></label>
                                <input type="text" class="form-control" name="default_value" value="{{ old('default_value', $custom_field->default_value ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Input Type <span> *</span></label>
                                <select class="select" name="input_type">
                                    <option>Text</option>
                                    <option>Textarea</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="localization-select pos-payment-method mb-3 d-flex align-items-center mb-0 w-100">
                                <div class="custom-control custom-checkbox">
                                    <label class="checkboxs mb-0 pb-0 line-height-1">
                                        <input type="checkbox" checked>
                                        <span class="checkmarks"></span>Required
                                    </label>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <label class="checkboxs mb-0 pb-0 line-height-1">
                                        <input type="checkbox" checked>
                                        <span class="checkmarks"></span>Disable
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user3" class="check" checked="">
                                <label for="user3" class="checktoggle"></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('custom-fields') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

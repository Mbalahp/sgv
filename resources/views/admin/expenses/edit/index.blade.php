@extends('layouts.main')
@section('title', 'Edit Expense')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Expense</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('expenses/' . ($expense->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Expense<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="expense" value="{{ old('expense', $expense->expense ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <div class="mb-3 summer-description-box">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="3" name="description">{{ old('description', $expense->description ?? '') }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Category<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="category">
                                    <option>Select</option>
                                    <option selected>Utilities</option>
                                    <option>Office Supplies</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label">Date<span class="text-danger ms-1">*</span></label>
                            <div class="mb-3 date-group mt-0">
                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="24 Dec 2024"  name="date" value="{{ old('date', $expense->date ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Amount<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="amount" value="{{ old('amount', $expense->amount ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Status<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="status">
                                    <option>Approved</option>
                                    <option>Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('expenses') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

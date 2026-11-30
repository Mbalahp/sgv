@extends('layouts.main')
@section('title', 'Edit Income')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Income</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('incomes/' . ($income->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Date<span class="text-danger ms-1">*</span></label>

                                <div class="input-groupicon calender-input">
                                    <i data-feather="calendar" class="info-img"></i>
                                    <input type="text" class="datetimepicker form-control p-2" placeholder="24 Dec 2024"  name="date" value="{{ old('date', $income->date ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 mb-3">
                                <label class="form-label">Category<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="category">
                                    <option>select</option>
                                    <option>Foreign investment</option>
                                    <option>Product Export</option>

                                </select>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">Store<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="store">
                                <option>select</option>
                                <option>Distribution center</option>
                                <option>Intelligent warehouse</option>

                            </select>
                        </div>
                        <div class="col-lg-6 mb-3">
                                <label class="form-label">Amount<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="amount" value="{{ old('amount', $income->amount ?? '') }}">
                        </div>
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">Account<span class="text-danger ms-1">*</span></label>
                            <select class="select" name="account">
                                <option>select</option>
                                <option selected>Zephyr Indira (3298784309485)</option>
                                <option>Quillon Elysia (5475878970090)</option>
                            </select>
                            </div>
                        <div class="col-lg-12">
                            <div class="summer-description-box">
                                <label class="form-label">Description</label>
                                <div class="editor2 pages-editor">Electricity Bill</div>
                                <p class="mt-1">Maximum 60 Words</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('incomes') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

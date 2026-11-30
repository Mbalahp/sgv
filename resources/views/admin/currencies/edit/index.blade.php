@extends('layouts.main')
@section('title', 'Edit Currency')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Currency</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('currencies/' . ($currency->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Currency Name <span> *</span></label>
                                <input type="text" class="form-control" name="currency_name" value="{{ old('currency_name', $currency->currency_name ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Currency Symbol <span> *</span></label>
                                <input type="text" class="form-control" name="currency_symbol" value="{{ old('currency_symbol', $currency->currency_symbol ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Currency Code <span> *</span></label>
                                <input type="text" class="form-control" name="currency_code" value="{{ old('currency_code', $currency->currency_code ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Currency Rate <span> *</span></label>
                                <input type="text" class="form-control" name="currency_rate" value="{{ old('currency_rate', $currency->currency_rate ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user5" class="check" checked="">
                                <label for="user5" class="checktoggle"></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('currencies') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

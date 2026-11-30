@extends('layouts.main')
@section('title', 'Edit Tax Rates')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Tax Rates</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('tax-rates/' . ($tax_rate->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Name <span> *</span></label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $tax_rate->name ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-0">
                                <label class="form-label">Tax Rate % <span> *</span></label>
                                <input type="text" class="form-control" name="tax_rate" value="{{ old('tax_rate', $tax_rate->tax_rate ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('tax-rates') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

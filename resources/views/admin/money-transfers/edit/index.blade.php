@extends('layouts.main')
@section('title', 'Edit Account')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Account</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('money-transfers/' . ($money_transfer->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">From Account<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="from_account">
                                    <option>Select</option>
                                    <option selected>3298784309485</option>
                                    <option>5475878970090</option>
                                    <option>3255465758698</option>
                                    <option>4353689870544</option>
                                </select>
                        </div>
                        <div class="col-lg-12 mb-3">
                            <label class="form-label">To Account<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="to_account">
                                    <option>Select</option>
                                    <option selected>4598489498498</option>
                                    <option>4494048448994</option>
                                    <option>6599481186468</option>
                                    <option>1948948498149</option>
                                </select>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-2 amount position-relative">
                                <label class="form-label">Amount<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="amount" value="{{ old('amount', $money_transfer->amount ?? '') }}">
                                <i class="ti ti-currency-dollar text-dark"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('money-transfers') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

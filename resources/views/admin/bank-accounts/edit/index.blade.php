@extends('layouts.main')
@section('title', 'Edit Bank Account')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Bank Account</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('bank-accounts/' . ($bank_account->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Bank Name <span> *</span></label>
                                <input type="text" class="form-control" name="bank_name" value="{{ old('bank_name', $bank_account->bank_name ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Account Number <span> *</span></label>
                                <input type="text" class="form-control" name="account_number" value="{{ old('account_number', $bank_account->account_number ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Account Name <span> *</span></label>
                                <input type="text" class="form-control" name="account_name" value="{{ old('account_name', $bank_account->account_name ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Branch <span> *</span></label>
                                <input type="text" class="form-control" name="branch" value="{{ old('branch', $bank_account->branch ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">IFSC <span> *</span></label>
                                <input type="text" class="form-control" name="ifsc" value="{{ old('ifsc', $bank_account->ifsc ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center mb-3">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user5" class="check" checked="">
                                <label for="user5" class="checktoggle"></label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Make as default</span>
                                <input type="checkbox" id="user6" class="check" checked="">
                                <label for="user6" class="checktoggle"></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('bank-accounts') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

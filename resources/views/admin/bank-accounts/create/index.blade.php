@extends('layouts.main')
@section('title', 'Add Bank Account')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Bank Account</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('bank-accounts') }}" method="POST" class="add-product-form">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Bank Name <span> *</span></label>
                                <input type="text" class="form-control" name="bank_name" value="{{ old('bank_name') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Account Number <span> *</span></label>
                                <input type="text" class="form-control" name="account_number" value="{{ old('account_number') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Account Name <span> *</span></label>
                                <input type="text" class="form-control" name="account_name" value="{{ old('account_name') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Branch <span> *</span></label>
                                <input type="text" class="form-control" name="branch" value="{{ old('branch') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">IFSC <span> *</span></label>
                                <input type="text" class="form-control" name="ifsc" value="{{ old('ifsc') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center mb-3">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user2" class="check" checked="">
                                <label for="user2" class="checktoggle"></label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Make as default</span>
                                <input type="checkbox" id="user3" class="check" checked="">
                                <label for="user3" class="checktoggle"></label>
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

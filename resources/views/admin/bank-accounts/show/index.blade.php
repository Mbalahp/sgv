@extends('layouts.main')
@section('title', 'Bank Account Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Bank Account</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('bank-accounts/' . ($bank_account->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Name</h4>
                            <h6>{{ $bank_account->name ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

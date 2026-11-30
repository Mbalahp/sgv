@extends('layouts.main')
@section('title', 'Money Transfer Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Money Transfer</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('money-transfers/' . ($money_transfer->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $money_transfer->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Reference Number</h4>
                            <h6>{{ $money_transfer->reference_number ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>From Account</h4>
                            <h6>{{ $money_transfer->from_account ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>To Account</h4>
                            <h6>{{ $money_transfer->to_account ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Amount</h4>
                            <h6>{{ $money_transfer->amount ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

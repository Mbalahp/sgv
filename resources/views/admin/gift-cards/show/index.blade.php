@extends('layouts.main')
@section('title', 'Gift Card Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Gift Card</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('gift-cards/' . ($gift_card->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Gift Card</h4>
                            <h6>{{ $gift_card->gift_card ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Customer</h4>
                            <h6>{{ $gift_card->customer ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Issued Date</h4>
                            <h6>{{ $gift_card->issued_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Expiry Date</h4>
                            <h6>{{ $gift_card->expiry_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Amount</h4>
                            <h6>{{ $gift_card->amount ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Balance</h4>
                            <h6>{{ $gift_card->balance ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $gift_card->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

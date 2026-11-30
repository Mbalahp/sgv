@extends('layouts.main')
@section('title', 'Currency Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Currency</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('currencies/' . ($currency->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Currency Name</h4>
                            <h6>{{ $currency->currency_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Code</h4>
                            <h6>{{ $currency->code ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Symbol</h4>
                            <h6>{{ $currency->symbol ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Exchange Rate</h4>
                            <h6>{{ $currency->exchange_rate ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $currency->created_on ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

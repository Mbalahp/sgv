@extends('layouts.main')
@section('title', 'Discount Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Discount</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('discounts/' . ($discount->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Name</h4>
                            <h6>{{ $discount->name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Value</h4>
                            <h6>{{ $discount->value ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Discount Plan</h4>
                            <h6>{{ $discount->discount_plan ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Valitidy</h4>
                            <h6>{{ $discount->valitidy ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Days</h4>
                            <h6>{{ $discount->days ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Products</h4>
                            <h6>{{ $discount->products ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $discount->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

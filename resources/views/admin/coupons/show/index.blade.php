@extends('layouts.main')
@section('title', 'Coupon Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Coupon</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('coupons/' . ($coupon->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Name</h4>
                            <h6>{{ $coupon->name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Code</h4>
                            <h6>{{ $coupon->code ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Description</h4>
                            <h6>{{ $coupon->description ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Type</h4>
                            <h6>{{ $coupon->type ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Discount</h4>
                            <h6>{{ $coupon->discount ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Limit</h4>
                            <h6>{{ $coupon->limit ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Valid</h4>
                            <h6>{{ $coupon->valid ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $coupon->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

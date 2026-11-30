@extends('layouts.main')
@section('title', 'Online Order Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Online Order</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('online-orders/' . ($online_order->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Customer</h4>
                            <h6>{{ $online_order->customer ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Reference</h4>
                            <h6>{{ $online_order->reference ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $online_order->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $online_order->status ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Grand Total</h4>
                            <h6>{{ $online_order->grand_total ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Paid</h4>
                            <h6>{{ $online_order->paid ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Due</h4>
                            <h6>{{ $online_order->due ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Payment Status</h4>
                            <h6>{{ $online_order->payment_status ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Biller</h4>
                            <h6>{{ $online_order->biller ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

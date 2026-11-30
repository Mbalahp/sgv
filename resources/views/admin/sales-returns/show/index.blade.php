@extends('layouts.main')
@section('title', 'Sales Return Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Sales Return</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('sales-returns/' . ($sales_return->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Product</h4>
                            <h6>{{ $sales_return->product ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $sales_return->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Customer</h4>
                            <h6>{{ $sales_return->customer ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $sales_return->status ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Total</h4>
                            <h6>{{ $sales_return->total ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Paid</h4>
                            <h6>{{ $sales_return->paid ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Due</h4>
                            <h6>{{ $sales_return->due ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Payment Status</h4>
                            <h6>{{ $sales_return->payment_status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

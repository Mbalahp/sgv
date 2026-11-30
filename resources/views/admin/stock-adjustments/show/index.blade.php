@extends('layouts.main')
@section('title', 'Stock Adjustment Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Stock Adjustment</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('stock-adjustments/' . ($stock_adjustment->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Warehouse</h4>
                            <h6>{{ $stock_adjustment->warehouse ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Store</h4>
                            <h6>{{ $stock_adjustment->store ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Product</h4>
                            <h6>{{ $stock_adjustment->product ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $stock_adjustment->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Person</h4>
                            <h6>{{ $stock_adjustment->person ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Qty</h4>
                            <h6>{{ $stock_adjustment->qty ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

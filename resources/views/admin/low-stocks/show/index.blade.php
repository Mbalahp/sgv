@extends('layouts.main')
@section('title', 'Low Stock Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Low Stock</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('low-stocks/' . ($low_stock->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Warehouse</h4>
                            <h6>{{ $low_stock->warehouse ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Store</h4>
                            <h6>{{ $low_stock->store ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Product Name</h4>
                            <h6>{{ $low_stock->product_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Category</h4>
                            <h6>{{ $low_stock->category ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>SKU</h4>
                            <h6>{{ $low_stock->sku ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Qty</h4>
                            <h6>{{ $low_stock->qty ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Qty Alert</h4>
                            <h6>{{ $low_stock->qty_alert ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

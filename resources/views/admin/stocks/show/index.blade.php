@extends('layouts.main')
@section('title', 'Stock Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Stock</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('stocks/' . ($stock->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Warehouse</h4>
                            <h6>{{ $stock->warehouse ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Store</h4>
                            <h6>{{ $stock->store ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Product</h4>
                            <h6>{{ $stock->product ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $stock->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Person</h4>
                            <h6>{{ $stock->person ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Qty</h4>
                            <h6>{{ $stock->qty ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

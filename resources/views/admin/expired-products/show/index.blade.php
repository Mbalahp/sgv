@extends('layouts.main')
@section('title', 'Expired Product Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Expired Product</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('expired-products/' . ($expired_product->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>SKU</h4>
                            <h6>{{ $expired_product->sku ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Product</h4>
                            <h6>{{ $expired_product->product ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Manufactured Date</h4>
                            <h6>{{ $expired_product->manufactured_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Expired Date</h4>
                            <h6>{{ $expired_product->expired_date ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

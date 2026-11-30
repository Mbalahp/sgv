@extends('layouts.main')
@section('title', 'Warehouse Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Warehouse</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('warehouses/' . ($warehouse->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Warehouse</h4>
                            <h6>{{ $warehouse->warehouse ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Contact Person</h4>
                            <h6>{{ $warehouse->contact_person ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Phone</h4>
                            <h6>{{ $warehouse->phone ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Total Products</h4>
                            <h6>{{ $warehouse->total_products ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Stock</h4>
                            <h6>{{ $warehouse->stock ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Qty</h4>
                            <h6>{{ $warehouse->qty ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $warehouse->created_on ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>status</h4>
                            <h6>{{ $warehouse->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

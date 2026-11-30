@extends('layouts.main')
@section('title', 'Purchase Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Purchase</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('purchases/' . ($purchase->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Supplier Name</h4>
                            <h6>{{ $purchase->supplier_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Reference</h4>
                            <h6>{{ $purchase->reference ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $purchase->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $purchase->status ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Total</h4>
                            <h6>{{ $purchase->total ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Paid</h4>
                            <h6>{{ $purchase->paid ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Due</h4>
                            <h6>{{ $purchase->due ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Payment Status</h4>
                            <h6>{{ $purchase->payment_status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

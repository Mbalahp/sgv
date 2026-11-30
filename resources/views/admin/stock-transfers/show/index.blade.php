@extends('layouts.main')
@section('title', 'Stock Transfer Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Stock Transfer</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('stock-transfers/' . ($stock_transfer->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>From Warehouse</h4>
                            <h6>{{ $stock_transfer->from_warehouse ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>To Warehouse</h4>
                            <h6>{{ $stock_transfer->to_warehouse ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>No of Products</h4>
                            <h6>{{ $stock_transfer->no_of_products ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Quantity Transfered</h4>
                            <h6>{{ $stock_transfer->quantity_transfered ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Ref Number</h4>
                            <h6>{{ $stock_transfer->ref_number ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $stock_transfer->date ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

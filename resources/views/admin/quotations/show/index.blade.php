@extends('layouts.main')
@section('title', 'Quotation Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Quotation</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('quotations/' . ($quotation->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Product Name</h4>
                            <h6>{{ $quotation->product_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Custmer Name</h4>
                            <h6>{{ $quotation->custmer_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $quotation->status ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Total</h4>
                            <h6>{{ $quotation->total ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

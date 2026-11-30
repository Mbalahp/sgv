@extends('layouts.main')
@section('title', 'Tax Rate Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Tax Rate</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('tax-rates/' . ($tax_rate->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Tax Name</h4>
                            <h6>{{ $tax_rate->tax_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Tax rates</h4>
                            <h6>{{ $tax_rate->tax_rates ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $tax_rate->created_on ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

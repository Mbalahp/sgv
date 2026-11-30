@extends('layouts.main')
@section('title', 'Customer Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Customer</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('customers/' . ($customer->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Code</h4>
                            <h6>{{ $customer->code ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Customer</h4>
                            <h6>{{ $customer->customer ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Email</h4>
                            <h6>{{ $customer->email ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Phone</h4>
                            <h6>{{ $customer->phone ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Country</h4>
                            <h6>{{ $customer->country ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $customer->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

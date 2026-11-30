@extends('layouts.main')
@section('title', 'Store Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Store</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('stores/' . ($store->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Store</h4>
                            <h6>{{ $store->store ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>User Name</h4>
                            <h6>{{ $store->user_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Email</h4>
                            <h6>{{ $store->email ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Phone</h4>
                            <h6>{{ $store->phone ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $store->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.main')
@section('title', 'Package Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Package</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('packages/' . ($package->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Plan Name</h4>
                            <h6>{{ $package->plan_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Plan Type</h4>
                            <h6>{{ $package->plan_type ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Total Subscribers</h4>
                            <h6>{{ $package->total_subscribers ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Price</h4>
                            <h6>{{ $package->price ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created Date</h4>
                            <h6>{{ $package->created_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $package->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.main')
@section('title', 'Discount Plan Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Discount Plan</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('discount-plans/' . ($discount_plan->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Plan Name</h4>
                            <h6>{{ $discount_plan->plan_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Customers</h4>
                            <h6>{{ $discount_plan->customers ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $discount_plan->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

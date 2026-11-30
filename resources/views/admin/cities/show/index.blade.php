@extends('layouts.main')
@section('title', 'City Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>City</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('cities/' . ($city->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>City Name</h4>
                            <h6>{{ $city->city_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>State Name</h4>
                            <h6>{{ $city->state_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Country Name</h4>
                            <h6>{{ $city->country_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $city->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

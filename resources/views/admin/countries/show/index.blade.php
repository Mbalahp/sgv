@extends('layouts.main')
@section('title', 'Country Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Country</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('countries/' . ($country->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Country Name</h4>
                            <h6>{{ $country->country_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Country Code</h4>
                            <h6>{{ $country->country_code ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $country->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.main')
@section('title', 'State Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>State</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('states/' . ($state->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>State Name</h4>
                            <h6>{{ $state->state_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Country Name</h4>
                            <h6>{{ $state->country_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $state->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

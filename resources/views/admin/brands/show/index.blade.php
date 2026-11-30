@extends('layouts.main')
@section('title', 'Brand Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Brand</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('brands/' . ($brand->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Brand</h4>
                            <h6>{{ $brand->brand ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created Date</h4>
                            <h6>{{ $brand->created_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $brand->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

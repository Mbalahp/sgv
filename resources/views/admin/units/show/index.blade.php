@extends('layouts.main')
@section('title', 'Unit Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Unit</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('units/' . ($unit->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Unit</h4>
                            <h6>{{ $unit->unit ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Short name</h4>
                            <h6>{{ $unit->short_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>No of Products</h4>
                            <h6>{{ $unit->no_of_products ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created Date</h4>
                            <h6>{{ $unit->created_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $unit->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

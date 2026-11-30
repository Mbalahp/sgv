@extends('layouts.main')
@section('title', 'Warranty Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Warranty</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('warranties/' . ($warranty->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Warranty</h4>
                            <h6>{{ $warranty->warranty ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Description</h4>
                            <h6>{{ $warranty->description ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Duration</h4>
                            <h6>{{ $warranty->duration ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $warranty->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

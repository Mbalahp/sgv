@extends('layouts.main')
@section('title', 'Shift Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Shift</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('shifts/' . ($shift->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Shift Name</h4>
                            <h6>{{ $shift->shift_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Timing</h4>
                            <h6>{{ $shift->timing ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Week off</h4>
                            <h6>{{ $shift->week_off ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $shift->created_on ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $shift->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

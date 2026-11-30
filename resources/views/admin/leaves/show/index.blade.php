@extends('layouts.main')
@section('title', 'Leave Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Leave</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('leaves/' . ($leave->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>ID</h4>
                            <h6>{{ $leave->id ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Employee</h4>
                            <h6>{{ $leave->employee ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Type</h4>
                            <h6>{{ $leave->type ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>From Date</h4>
                            <h6>{{ $leave->from_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>To Date</h4>
                            <h6>{{ $leave->to_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Days/Hours</h4>
                            <h6>{{ $leave->days_hours ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Applied On</h4>
                            <h6>{{ $leave->applied_on ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Shift</h4>
                            <h6>{{ $leave->shift ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $leave->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

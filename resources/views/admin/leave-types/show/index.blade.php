@extends('layouts.main')
@section('title', 'Leave Type Details')
@section('page_class', 'd-flex flex-column')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Leave Type</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('leave-types/' . ($leave_type->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Leave Type</h4>
                            <h6>{{ $leave_type->leave_type ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Leave Quota</h4>
                            <h6>{{ $leave_type->leave_quota ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $leave_type->created_on ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $leave_type->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

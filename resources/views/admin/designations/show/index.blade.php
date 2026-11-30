@extends('layouts.main')
@section('title', 'Designation Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Designation</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('designations/' . ($designation->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Designation</h4>
                            <h6>{{ $designation->designation ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Department</h4>
                            <h6>{{ $designation->department ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Members</h4>
                            <h6>{{ $designation->members ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Total Members</h4>
                            <h6>{{ $designation->total_members ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $designation->created_on ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $designation->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

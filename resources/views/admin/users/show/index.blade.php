@extends('layouts.main')
@section('title', 'User Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>User</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('users/' . ($user->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>User Name</h4>
                            <h6>{{ $user->user_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Phone</h4>
                            <h6>{{ $user->phone ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Email</h4>
                            <h6>{{ $user->email ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Role</h4>
                            <h6>{{ $user->role ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $user->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

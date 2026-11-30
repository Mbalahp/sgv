@extends('layouts.main')
@section('title', 'Banned Ip Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Banned Ip</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('banned-ips/' . ($banned_ip->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>IP Address</h4>
                            <h6>{{ $banned_ip->ip_address ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Reason</h4>
                            <h6>{{ $banned_ip->reason ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $banned_ip->created_on ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

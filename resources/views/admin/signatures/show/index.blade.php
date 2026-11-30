@extends('layouts.main')
@section('title', 'Signature Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Signature</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('signatures/' . ($signature->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Signature Name</h4>
                            <h6>{{ $signature->signature_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Signature</h4>
                            <h6>{{ $signature->signature ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $signature->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

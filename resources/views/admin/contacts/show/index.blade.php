@extends('layouts.main')
@section('title', 'Contact Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Contact</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('contacts/' . ($contact->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Name</h4>
                            <h6>{{ $contact->name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Email</h4>
                            <h6>{{ $contact->email ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Phone</h4>
                            <h6>{{ $contact->phone ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Role</h4>
                            <h6>{{ $contact->role ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $contact->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

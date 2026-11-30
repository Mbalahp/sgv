@extends('layouts.main')
@section('title', 'Biller Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Biller</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('billers/' . ($biller->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Code</h4>
                            <h6>{{ $biller->code ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Biller</h4>
                            <h6>{{ $biller->biller ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Company Name</h4>
                            <h6>{{ $biller->company_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Email</h4>
                            <h6>{{ $biller->email ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Phone</h4>
                            <h6>{{ $biller->phone ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Phone</h4>
                            <h6>{{ $biller->phone_2 ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Country</h4>
                            <h6>{{ $biller->country ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

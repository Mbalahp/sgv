@extends('layouts.main')
@section('title', 'Company Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Company</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('companies/' . ($company->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Company Name</h4>
                            <h6>{{ $company->company_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Email</h4>
                            <h6>{{ $company->email ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Account URL</h4>
                            <h6>{{ $company->account_url ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Plan</h4>
                            <h6>{{ $company->plan ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created Date</h4>
                            <h6>{{ $company->created_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $company->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

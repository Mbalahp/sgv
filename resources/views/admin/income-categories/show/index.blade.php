@extends('layouts.main')
@section('title', 'Income Category Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Income Category</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('income-categories/' . ($income_category->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Code</h4>
                            <h6>{{ $income_category->code ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Category</h4>
                            <h6>{{ $income_category->category ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Added Date</h4>
                            <h6>{{ $income_category->added_date ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

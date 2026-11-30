@extends('layouts.main')
@section('title', 'Income Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Income</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('incomes/' . ($income->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $income->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Reference</h4>
                            <h6>{{ $income->reference ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Store</h4>
                            <h6>{{ $income->store ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Category</h4>
                            <h6>{{ $income->category ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Notes</h4>
                            <h6>{{ $income->notes ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Amount</h4>
                            <h6>{{ $income->amount ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

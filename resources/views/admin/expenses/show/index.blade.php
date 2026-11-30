@extends('layouts.main')
@section('title', 'Expense Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Expense</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('expenses/' . ($expense->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Reference</h4>
                            <h6>{{ $expense->reference ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Expense Name</h4>
                            <h6>{{ $expense->expense_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Category</h4>
                            <h6>{{ $expense->category ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Description</h4>
                            <h6>{{ $expense->description ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $expense->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Amount</h4>
                            <h6>{{ $expense->amount ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $expense->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

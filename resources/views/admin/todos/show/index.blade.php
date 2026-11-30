@extends('layouts.main')
@section('title', 'Todo Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Todo</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('todos/' . ($todo->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Company Name</h4>
                            <h6>{{ $todo->company_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Tags</h4>
                            <h6>{{ $todo->tags ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Assignee</h4>
                            <h6>{{ $todo->assignee ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $todo->created_on ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Progress</h4>
                            <h6>{{ $todo->progress ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Due Date</h4>
                            <h6>{{ $todo->due_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $todo->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

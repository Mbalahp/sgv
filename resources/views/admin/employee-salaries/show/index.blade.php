@extends('layouts.main')
@section('title', 'Employee Salary Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Employee Salary</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('employee-salaries/' . ($employee_salary->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>ID</h4>
                            <h6>{{ $employee_salary->id ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Employee</h4>
                            <h6>{{ $employee_salary->employee ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Email</h4>
                            <h6>{{ $employee_salary->email ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Salary</h4>
                            <h6>{{ $employee_salary->salary ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $employee_salary->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

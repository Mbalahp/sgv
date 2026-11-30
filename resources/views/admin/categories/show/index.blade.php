@extends('layouts.main')
@section('title', 'Category Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Category</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('categories/' . ($category->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Category</h4>
                            <h6>{{ $category->category ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Category slug</h4>
                            <h6>{{ $category->category_slug ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created On</h4>
                            <h6>{{ $category->created_on ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $category->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

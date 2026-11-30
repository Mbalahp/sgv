@extends('layouts.main')
@section('title', 'Blog Category Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Blog Category</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('blog-categories/' . ($blog_category->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Category</h4>
                            <h6>{{ $blog_category->category ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created Date</h4>
                            <h6>{{ $blog_category->created_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $blog_category->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

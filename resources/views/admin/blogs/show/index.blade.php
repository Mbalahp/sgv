@extends('layouts.main')
@section('title', 'Blog Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Blog</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('blogs/' . ($blog->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Name</h4>
                            <h6>{{ $blog->name ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

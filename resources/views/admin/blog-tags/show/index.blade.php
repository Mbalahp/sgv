@extends('layouts.main')
@section('title', 'Blog Tag Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Blog Tag</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('blog-tags/' . ($blog_tag->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Tags</h4>
                            <h6>{{ $blog_tag->tags ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created Date</h4>
                            <h6>{{ $blog_tag->created_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $blog_tag->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

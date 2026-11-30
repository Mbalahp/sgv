@extends('layouts.main')
@section('title', 'Testimonial Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Testimonial</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('testimonials/' . ($testimonial->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Author</h4>
                            <h6>{{ $testimonial->author ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Role</h4>
                            <h6>{{ $testimonial->role ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Content</h4>
                            <h6>{{ $testimonial->content ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Ratings</h4>
                            <h6>{{ $testimonial->ratings ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created Date</h4>
                            <h6>{{ $testimonial->created_date ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

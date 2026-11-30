@extends('layouts.main')
@section('title', 'Review Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Review</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('reviews/' . ($review->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Product Name</h4>
                            <h6>{{ $review->product_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Author</h4>
                            <h6>{{ $review->author ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Review</h4>
                            <h6>{{ $review->review ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Ratings</h4>
                            <h6>{{ $review->ratings ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Date</h4>
                            <h6>{{ $review->date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $review->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

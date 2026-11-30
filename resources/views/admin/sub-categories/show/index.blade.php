@extends('layouts.main')
@section('title', 'Sub Category Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Sub Category</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('sub-categories/' . ($sub_category->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Image</h4>
                            <h6>{{ $sub_category->image ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Sub Category</h4>
                            <h6>{{ $sub_category->sub_category ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Category</h4>
                            <h6>{{ $sub_category->category ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Category Code</h4>
                            <h6>{{ $sub_category->category_code ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Description</h4>
                            <h6>{{ $sub_category->description ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $sub_category->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

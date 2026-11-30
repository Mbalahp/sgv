@extends('layouts.main')
@section('title', 'Faq Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Faq</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('faqs/' . ($faq->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Questions</h4>
                            <h6>{{ $faq->questions ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Answers</h4>
                            <h6>{{ $faq->answers ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Category</h4>
                            <h6>{{ $faq->category ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

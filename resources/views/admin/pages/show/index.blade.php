@extends('layouts.main')
@section('title', 'Page Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Page</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('pages/' . ($page->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Page</h4>
                            <h6>{{ $page->page ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Page Slug</h4>
                            <h6>{{ $page->page_slug ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Last Edited</h4>
                            <h6>{{ $page->last_edited ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $page->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

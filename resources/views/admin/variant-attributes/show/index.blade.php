@extends('layouts.main')
@section('title', 'Variant Attribute Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Variant Attribute</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('variant-attributes/' . ($variant_attribute->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Variant</h4>
                            <h6>{{ $variant_attribute->variant ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Values</h4>
                            <h6>{{ $variant_attribute->values ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Created Date</h4>
                            <h6>{{ $variant_attribute->created_date ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $variant_attribute->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.main')
@section('title', 'Custom Field Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Custom Field</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('custom-fields/' . ($custom_field->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Module</h4>
                            <h6>{{ $custom_field->module ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Label</h4>
                            <h6>{{ $custom_field->label ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Type</h4>
                            <h6>{{ $custom_field->type ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Default Value</h4>
                            <h6>{{ $custom_field->default_value ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Required/Disable</h4>
                            <h6>{{ $custom_field->required_disable ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Status</h4>
                            <h6>{{ $custom_field->status ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

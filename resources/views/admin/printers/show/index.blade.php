@extends('layouts.main')
@section('title', 'Printer Details')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Printer</h4>
                <h6>Details</h6>
            </div>
            <div class="page-btn">
                <a href="{{ url('printers/' . ($printer->id ?? 1) . '/edit') }}" class="btn btn-primary">Editar</a>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="productdetails">
                    <ul class="product-bar">
                        <li>
                            <h4>Printer Name</h4>
                            <h6>{{ $printer->printer_name ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Connection type</h4>
                            <h6>{{ $printer->connection_type ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>IP Address</h4>
                            <h6>{{ $printer->ip_address ?? '' }}</h6>
                        </li>
                        <li>
                            <h4>Port</h4>
                            <h6>{{ $printer->port ?? '' }}</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

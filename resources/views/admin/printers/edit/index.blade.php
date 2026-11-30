@extends('layouts.main')
@section('title', 'Add Printer')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Add Printer</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('printers/' . ($printer->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Printer Name <span> *</span></label>
                                <input type="text" class="form-control" name="printer_name" value="{{ old('printer_name', $printer->printer_name ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Connection Type <span> *</span></label>
                                <select class="select" name="connection_type">
                                    <option>Network</option>
                                    <option>IP Address</option>
                                    <option>Port</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">IP Address <span> *</span></label>
                                <input type="text" class="form-control" name="ip_address" value="{{ old('ip_address', $printer->ip_address ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-0">
                                <label class="form-label">Port <span> *</span></label>
                                <input type="text" class="form-control" name="port" value="{{ old('port', $printer->port ?? '') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('printers') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

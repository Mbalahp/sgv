@extends('layouts.main')
@section('title', 'Edit Ban IP Address')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Ban IP Address</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('banned-ips/' . ($banned_ip->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">IP Address<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="ip_address" value="{{ old('ip_address', $banned_ip->ip_address ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group summer-description-box transfer">
                                <label class="form-label">Description</label>
                                <div class="editor2 pages-editor">Temporarily block to protect user accounts from internet fraudsters.</div>
                                <p>Maximum 60 Characters</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('banned-ips') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

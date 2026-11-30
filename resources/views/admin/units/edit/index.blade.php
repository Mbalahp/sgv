@extends('layouts.main')
@section('title', 'Edit Unit')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Unit</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('units/' . ($unit->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Unit<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="unit" value="{{ old('unit', $unit->unit ?? '') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Short Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="short_name" value="{{ old('short_name', $unit->short_name ?? '') }}">
                    </div>
                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="user3" class="check" checked="">
                            <label for="user3" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('units') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

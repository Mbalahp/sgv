@extends('layouts.main')
@section('title', 'Edit Warrranty')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Warrranty</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('warranties/' . ($warranty->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Warranty<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" name="warranty" value="{{ old('warranty', $warranty->warranty ?? '') }}">
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Duration<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="duration" value="{{ old('duration', $warranty->duration ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Period<span class="text-danger ms-1">*</span></label>
                                <select class="select" name="period">
                                    <option>Month</option>
                                    <option>Year</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Description<span class="text-danger ms-1">*</span></label>
                                <textarea class="form-control" name="description">{{ old('description', $warranty->description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                            <span class="status-label">Status</span>
                            <input type="checkbox" id="user3" class="check">
                            <label for="user3" class="checktoggle"></label>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('warranties') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

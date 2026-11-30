@extends('layouts.main')
@section('title', 'Edit Expense Category')

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Expense Category</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('expense-categories/' . ($expense_category->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Category<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control" name="category" value="{{ old('category', $expense_category->category ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3 summer-description-box">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="3" name="description">{{ old('description', $expense_category->description ?? '') }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                <span class="status-label">Status</span>
                                <input type="checkbox" id="user2" class="check" checked>
                                <label for="user2" class="checktoggle">    </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('expense-categories') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

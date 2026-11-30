@extends('layouts.main')
@section('title', 'Edit Income Category')

@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/quill/quill.snow.css') }}">
@endpush

@section('content')
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Edit Income Category</h4>
                </div>
            </div>
        </div>
        <form action="{{ url('income-categories/' . ($income_category->id ?? 1)) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3 position-relative">
                                <label class="form-label">Code<span class="text-danger ms-1">*</span></label>
                                <input type="text" class="form-control list" name="code" value="{{ old('code', $income_category->code ?? '') }}">

                            </div>
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label">Enter Name<span class="text-danger ms-1">*</span></label>
                            <input type="text" class="form-control" name="enter_name" value="{{ old('enter_name', $income_category->enter_name ?? '') }}">
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ url('income-categories') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('build/assets/plugins/quill/quill.min.js') }}"></script>
@endpush

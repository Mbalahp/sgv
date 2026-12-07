@extends('layouts.main')
@section('title', 'Nova subcategoria')

@section('content')
   <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <h4 class="fw-bold">Nova subcategoria</h4>
                </div>
            </div>
            <ul class="table-top-head">
            </ul>
        </div>
        <form action="{{ route('subcategories.store') }}" method="POST" class="add-product-form">
            @csrf
            <div class="add-product">
                <div class="accordions-items-seperate" id="accordionSpacingExample">
                    <div class="accordion-item border mb-4">
                        <h2 class="accordion-header" id="headingSpacingOne">
                            <div class="accordion-button collapsed bg-white" data-bs-toggle="collapse"
                                data-bs-target="#SpacingOne" aria-expanded="true" aria-controls="SpacingOne">
                                <div class="d-flex align-items-center justify-content-between flex-fill">
                                    <h5 class="d-flex align-items-center"><i data-feather="info"
                                            class="text-primary me-2"></i><span>Informações da subcategoria</span></h5>
                                </div>
                            </div>
                        </h2>
                        <div id="SpacingOne" class="accordion-collapse collapse show" aria-labelledby="headingSpacingOne">
                            <div class="accordion-body border-top">
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="category_id" class="form-label">Categoria</label>
                                            <select id="category_id" name="category_id" class="form-select" required>
                                                <option value="">Selecione uma categoria</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nome da subcategoria</label>
                                            <input id="name" type="text" name="name" class="form-control"
                                                value="{{ old('name') }}" required>
                                            @error('name')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="description" class="form-label">Descrição</label>
                                            <input id="description" type="text" name="description" class="form-control"
                                                value="{{ old('description') }}">
                                            @error('description')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" class="btn btn-primary">
                                        Adicionar subcategoria
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

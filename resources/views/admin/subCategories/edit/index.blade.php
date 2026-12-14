{{-- View de edição da subcategoria. --}}
@extends('layouts.admin.main')
@section('title', 'Edit Subcategory')

@section('content')
   <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar subcategoria</h4>
                <h6>Atualize os dados de {{ $subcategory->name }}</h6>
            </div>
        </div>

        <form action="{{ route('subcategories.update', $subcategory) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Categoria</label>
                                <select id="category_id" name="category_id" class="form-select" required>
                                    <option value="">Selecione uma categoria</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $subcategory->category_id) == $category->id ? 'selected' : '' }}>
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
                                    value="{{ old('name', $subcategory->name) }}" required>
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                         <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">Descrição</label>
                                <input id="description" type="text" name="description" class="form-control"
                                    value="{{ old('description', $subcategory->description) }}">
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('subcategories.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Salvar alterações</button>
                </div>
            </div>
        </form>
    </div>
@endsection

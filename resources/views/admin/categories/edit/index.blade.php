{{-- View de edição da categoria. --}}
@extends('layouts.admin.main')
@section('title', 'Edit Category')

@section('content')
   <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar informações da Categoria</h4>
                <h6>Atualize os dados de {{ $category->name }}</h6>
            </div>
        </div>

        <form action="{{ route('categories.update', $category) }}" method="POST" class="add-product-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nome da categoria</label>
                                <input id="name" type="text" name="name" class="form-control"
                                    value="{{ old('name', $category->name) }}" >
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                         <div class="col-sm-6 col-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">Descrição da categoria</label>
                                <input id="description" type="text" name="description" class="form-control"
                                    value="{{ old('description', $category->description) }}" >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Salvar alterações</button>
                </div>
            </div>
        </form>
    </div>
@endsection

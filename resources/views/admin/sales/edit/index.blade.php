@extends('layouts.main')
@section('title', 'Editar venda')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar venda #{{ $sale->id }}</h4>
                <h6>Atualize os dados da venda</h6>
            </div>
            <a href="{{ route('sales.show', $sale) }}" class="btn btn-light">Voltar</a>
        </div>
        @include('admin.sales.form')
    </div>
@endsection

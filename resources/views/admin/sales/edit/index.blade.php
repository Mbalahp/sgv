@extends('layouts.admin.main')
@section('title', 'Editar venda')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar venda Nº {{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</h4>
                <h6>Altere o cliente, os artigos, as quantidades ou os valores recebidos</h6>
            </div>
        </div>

        @include('admin.sales.partials.form')
    </div>
@endsection

@extends('layouts.admin.main')
@section('title', 'Nova venda')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Nova venda</h4>
                <h6>Caixa: registe vários produtos, receba em Kz e calcule o troco</h6>
            </div>
        </div>

        @include('admin.sales.partials.form')
    </div>
@endsection

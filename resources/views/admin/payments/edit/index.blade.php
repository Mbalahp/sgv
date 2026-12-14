{{-- View de edição do pagamento. --}}
@extends('layouts.admin.main')
@section('title', 'Editar pagamento')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar pagamento #{{ $payment->id }}</h4>
                <h6>Atualize os dados do pagamento</h6>
            </div>
            <a href="{{ route('payments.show', $payment) }}" class="btn btn-light">Voltar</a>
        </div>
        @include('admin.payments.form')
    </div>
@endsection

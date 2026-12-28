@extends('layouts.admin.main')
@section('title', 'Novo perfil')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Novo perfil de acesso</h4>
                <h6>Escolha as permissões necessárias para este perfil</h6>
            </div>
        </div>
        @include('admin.roles.partials.form', ['role' => null])
    </div>
@endsection

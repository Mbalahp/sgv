@extends('layouts.admin.main')
@section('title', 'Editar perfil')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar perfil: {{ $role->name }}</h4>
                <h6>As alterações aplicam-se aos funcionários associados</h6>
            </div>
        </div>
        @include('admin.roles.partials.form', ['role' => $role])
    </div>
@endsection

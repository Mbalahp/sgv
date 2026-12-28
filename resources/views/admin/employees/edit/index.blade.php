@extends('layouts.admin.main')
@section('title', 'Editar funcionário')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar funcionário</h4>
                <h6>Código: {{ $employee->code }}</h6>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="employee-name" class="form-label">Nome</label>
                            <input id="employee-name" name="name" class="form-control"
                                value="{{ old('name', $employee->name) }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-email" class="form-label">Email de acesso</label>
                            <input id="employee-email" name="email" type="email" class="form-control"
                                value="{{ old('email', $employee->email) }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-phone" class="form-label">Telefone</label>
                            <input id="employee-phone" name="phone" class="form-control"
                                value="{{ old('phone', $employee->phone) }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-address" class="form-label">Endereço</label>
                            <input id="employee-address" name="address" class="form-control"
                                value="{{ old('address', $employee->adress) }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-gender" class="form-label">Género</label>
                            <select id="employee-gender" name="gender" class="form-select" required>
                                @foreach (['Feminino', 'Masculino', 'Outro'] as $gender)
                                    <option value="{{ $gender }}"
                                        @selected(old('gender', $employee->gender) === $gender)>
                                        {{ $gender }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-role" class="form-label">Perfil de acesso</label>
                            <select id="employee-role" name="role_id" class="form-select" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        @selected((string) old('role_id', $employee->user->role_id) === (string) $role->id)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-status" class="form-label">Estado da conta</label>
                            <select id="employee-status" name="is_active" class="form-select" required>
                                <option value="1" @selected((string) old('is_active', (int) $employee->user->is_active) === '1')>
                                    Ativa
                                </option>
                                <option value="0" @selected((string) old('is_active', (int) $employee->user->is_active) === '0')>
                                    Inativa
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-password" class="form-label">Nova palavra-passe (opcional)</label>
                            <input id="employee-password" name="password" type="password" class="form-control"
                                autocomplete="new-password">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-password-confirmation" class="form-label">Confirmar nova palavra-passe</label>
                            <input id="employee-password-confirmation" name="password_confirmation" type="password"
                                class="form-control" autocomplete="new-password">
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                </div>
            </div>
        </form>
    </div>
@endsection

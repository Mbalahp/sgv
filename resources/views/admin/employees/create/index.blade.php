@extends('layouts.admin.main')
@section('title', 'Novo funcionário')
@section('content')
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Novo funcionário</h4>
                <h6>Será criada uma conta de acesso com o perfil seleccionado</h6>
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

        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @if ($unassignedUsers->isNotEmpty())
                            <div class="col-12 mb-3">
                                <label for="employee-existing-user" class="form-label">Conta de acesso</label>
                                <select id="employee-existing-user" name="existing_user_id" class="form-select">
                                    <option value="">Criar uma nova conta</option>
                                    @foreach ($unassignedUsers as $unassignedUser)
                                        <option value="{{ $unassignedUser->id }}"
                                            @selected((string) old('existing_user_id') === (string) $unassignedUser->id)>
                                            {{ $unassignedUser->name }} — {{ $unassignedUser->email }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">
                                    Pode associar uma conta existente, como a conta de administrador, a este funcionário.
                                </small>
                            </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <label for="employee-name" class="form-label">Nome</label>
                            <input id="employee-name" name="name" class="form-control" value="{{ old('name') }}"
                                maxlength="255" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-email" class="form-label">Email de acesso</label>
                            <input id="employee-email" name="email" type="email" class="form-control"
                                value="{{ old('email') }}" maxlength="255" data-new-account-field required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-phone" class="form-label">Telefone</label>
                            <input id="employee-phone" name="phone" class="form-control" value="{{ old('phone') }}"
                                maxlength="255" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-address" class="form-label">Endereço</label>
                            <input id="employee-address" name="address" class="form-control"
                                value="{{ old('address') }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-gender" class="form-label">Género</label>
                            <select id="employee-gender" name="gender" class="form-select" required>
                                <option value="">Seleccione</option>
                                @foreach (['Feminino', 'Masculino', 'Outro'] as $gender)
                                    <option value="{{ $gender }}" @selected(old('gender') === $gender)>
                                        {{ $gender }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-role" class="form-label">Perfil de acesso</label>
                            <select id="employee-role" name="role_id" class="form-select" required>
                                <option value="">Seleccione um perfil</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-password" class="form-label">Palavra-passe</label>
                            <input id="employee-password" name="password" type="password" class="form-control"
                                autocomplete="new-password" data-new-account-field required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="employee-password-confirmation" class="form-label">Confirmar palavra-passe</label>
                            <input id="employee-password-confirmation" name="password_confirmation" type="password"
                                class="form-control" autocomplete="new-password" data-new-account-field required>
                        </div>
                    </div>
                    <p class="text-muted mb-0">O código do funcionário é gerado automaticamente e usado nas vendas.</p>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Criar funcionário</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const existingUser = document.getElementById('employee-existing-user');
            const newAccountFields = document.querySelectorAll('[data-new-account-field]');

            const updateAccountFields = function () {
                const useExistingAccount = existingUser && existingUser.value !== '';

                newAccountFields.forEach(function (field) {
                    field.required = !useExistingAccount;
                    field.disabled = useExistingAccount;
                });
            };

            if (existingUser) {
                existingUser.addEventListener('change', updateAccountFields);
                updateAccountFields();
            }
        });
    </script>
@endpush

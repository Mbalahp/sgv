@extends('layouts.admin.main')
@section('title', 'Editar perfil')
@section('content')
    <div class="content">
        {{-- Identifica o perfil que será atualizado e avisa que a alteração afeta os utilizadores associados. --}}
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Editar perfil: {{ $role->name }}</h4>
                <h6>As alterações aplicam-se aos funcionários associados</h6>
            </div>
        </div>

        {{-- Apresenta os erros de validação mantendo o formulário submetido. --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PUT atualiza o perfil existente; CSRF e method spoofing protegem a operação. --}}
        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    @if (! $role->is_system)
                        <div class="row">
                            {{-- Nome do perfil é único; a descrição explica a finalidade para os administradores. --}}
                            <div class="col-md-6 mb-3">
                                <label for="role-name" class="form-label">Nome do perfil</label>
                                <input id="role-name" name="name" class="form-control"
                                    value="{{ old('name', $role->name) }}" maxlength="100" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="role-description" class="form-label">Descrição</label>
                                <input id="role-description" name="description" class="form-control"
                                    value="{{ old('description', $role->description) }}" maxlength="255">
                            </div>
                        </div>
                    @else
                        <p class="text-muted">Este perfil de sistema mantém as permissões protegidas; apenas o destino de login pode ser alterado.</p>
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="login-route" class="form-label">Rota após iniciar sessão</label>
                            <select id="login-route" name="login_route" class="form-select">
                                <option value="">Destino padrão do Fortify</option>
                                @foreach ($loginRoutes as $routeName => $uri)
                                    <option value="{{ $routeName }}"
                                        @selected(old('login_route', $role->login_route) === $routeName)>
                                        {{ $routeName }} — /{{ ltrim($uri, '/') }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Escolha uma rota GET sem parâmetros que este perfil possa acessar.</small>
                        </div>
                    </div>

                    @if (! $role->is_system)
                        <h5 class="mb-3">Permissões por módulo</h5>
                        <div class="row">
                            {{-- O controlador só fornece grupos que o ator pode delegar. --}}
                            @foreach ($permissionGroups as $module => $permissions)
                                <div class="col-xl-4 col-md-6 mb-3">
                                    <div class="border rounded h-100">
                                        <div class="bg-light p-3 fw-semibold text-capitalize">
                                            {{ str_replace('_', ' ', $module) }}
                                        </div>
                                        <div class="p-3">
                                            @foreach ($permissions as $action => $label)
                                                {{-- O mesmo identificador recurso.ação é enviado e verificado no servidor. --}}
                                                @php($permissionKey = "{$module}.{$action}")
                                                <label class="d-flex align-items-center gap-2 mb-2">
                                                    <input type="checkbox" name="permissions[]" value="{{ $permissionKey }}"
                                                        {{-- Restaura valores inválidos enviados anteriormente ou usa a configuração atual. --}}
                                                        @checked(in_array($permissionKey, old('permissions', $role->permissions ?? []), true))>
                                                    <span>{{ $label }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                {{-- Cancelar abandona alterações; guardar atualiza todos os utilizadores deste perfil. --}}
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar perfil</button>
                </div>
            </div>
        </form>
    </div>
@endsection

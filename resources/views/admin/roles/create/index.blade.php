@extends('layouts.admin.main')
@section('title', 'Novo perfil')
@section('content')
    <div class="content">
        {{-- Apresenta a finalidade do formulário de criação de um perfil novo. --}}
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Novo perfil de acesso</h4>
                <h6>Escolha as permissões necessárias para este perfil</h6>
            </div>
        </div>

        {{-- Os erros incluem nome duplicado e chaves de permissões fora do catálogo autorizado. --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- POST cria o perfil; o token CSRF protege a submissão do formulário. --}}
        <form action="{{ route('roles.store') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        {{-- Nome identifica o perfil e deve ser único; descrição é opcional. --}}
                        <div class="col-md-6 mb-3">
                            <label for="role-name" class="form-label">Nome do perfil</label>
                            <input id="role-name" name="name" class="form-control"
                                value="{{ old('name') }}" maxlength="100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="role-description" class="form-label">Descrição</label>
                            <input id="role-description" name="description" class="form-control"
                                value="{{ old('description') }}" maxlength="255">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="login-route" class="form-label">Rota após iniciar sessão</label>
                            <select id="login-route" name="login_route" class="form-select">
                                <option value="">Destino padrão do Fortify</option>
                                @foreach ($loginRoutes as $routeName => $uri)
                                    <option value="{{ $routeName }}" @selected(old('login_route') === $routeName)>
                                        {{ $routeName }} — /{{ ltrim($uri, '/') }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Escolha uma rota GET sem parâmetros que este perfil possa acessar.</small>
                        </div>
                    </div>

                    <h5 class="mb-3">Permissões por módulo</h5>
                    <div class="row">
                        {{-- Cada grupo corresponde a um recurso do catálogo; os grupos já chegam
                             filtrados pelo controlador conforme os direitos do ator atual. --}}
                        @foreach ($permissionGroups as $module => $permissions)
                            <div class="col-xl-4 col-md-6 mb-3">
                                <div class="border rounded h-100">
                                    <div class="bg-light p-3 fw-semibold text-capitalize">
                                        {{ str_replace('_', ' ', $module) }}
                                    </div>
                                    <div class="p-3">
                                        @foreach ($permissions as $action => $label)
                                            {{-- A chave persistida segue o formato recurso.ação usado pelo middleware. --}}
                                            @php($permissionKey = "{$module}.{$action}")
                                            <label class="d-flex align-items-center gap-2 mb-2">
                                                <input type="checkbox" name="permissions[]" value="{{ $permissionKey }}"
                                                    {{-- old() mantém as caixas marcadas se a validação devolver o formulário. --}}
                                                    @checked(in_array($permissionKey, old('permissions', []), true))>
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                {{-- Volta sem gravar ou envia o novo perfil com as permissões marcadas. --}}
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Criar perfil</button>
                </div>
            </div>
        </form>
    </div>
@endsection

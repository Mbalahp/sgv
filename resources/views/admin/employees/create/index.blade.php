@extends('layouts.admin.main')
@section('title', 'Novo funcionário')
@section('content')
    <div class="content">
        {{-- Cabeçalho informa que o registo cria também uma identidade de acesso. --}}
        <div class="page-header">
            <div class="page-title">
                <h4 class="fw-bold">Novo funcionário</h4>
                <h6>Será criada uma conta de acesso com o perfil seleccionado</h6>
            </div>
        </div>

        {{-- Erros de validação são apresentados em conjunto para que nenhum campo fique sem feedback. --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- O formulário envia os dados ao endpoint administrativo protegido por CSRF. --}}
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @if ($unassignedUsers->isNotEmpty())
                            {{-- Selecione uma conta sem funcionário para a associar, ou deixe vazio para criar uma conta nova. --}}
                            <div class="col-12 mb-3">
                                <label for="employee-existing-user" class="form-label">Conta de acesso</label>
                                <select id="employee-existing-user" name="existing_user_id" class="form-select">
                                    {{-- O valor vazio escolhe o fluxo de criação de email e password novos. --}}
                                    <option value="">Criar uma nova conta</option>
                                    @foreach ($unassignedUsers as $unassignedUser)
                                        {{-- O ID é enviado ao servidor; nome e email ajudam a identificar a conta. --}}
                                        <option value="{{ $unassignedUser->id }}"
                                            @selected((string) old('existing_user_id') === (string) $unassignedUser->id)>
                                            {{ $unassignedUser->name }} — {{ $unassignedUser->email }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        {{-- Nome apresentado no painel e sincronizado com a conta de acesso. --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee-name" class="form-label">Nome</label>
                            <input id="employee-name" name="name" class="form-control" value="{{ old('name') }}"
                                maxlength="255" required>
                        </div>
                        {{-- Email e credenciais só são necessários para o fluxo de conta nova.
                             O script do layout oculta e desativa estes campos ao escolher conta existente. --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee-email" class="form-label">Email de acesso</label>
                            <input id="employee-email" name="email" type="email" class="form-control"
                                value="{{ old('email') }}" maxlength="255" data-new-account-field required>
                        </div>
                        {{-- Dados de contacto e identificação gravados no registo do funcionário. --}}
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
                        {{-- As opções são limitadas pelo controlador às categorias permitidas neste sistema. --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee-gender" class="form-label">Género</label>
                            <select id="employee-gender" name="gender" class="form-select" required>
                                <option value="">Seleccione</option>
                                @foreach (['Feminino', 'Masculino', 'Outro'] as $gender)
                                    {{-- O valor submetido é também o texto mostrado no seletor. --}}
                                    <option value="{{ $gender }}" @selected(old('gender') === $gender)>
                                        {{ $gender }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- O perfil determina as rotas e ações que a nova conta poderá utilizar. --}}
                        <div class="col-md-6 mb-3">
                            <label for="employee-role" class="form-label">Perfil de acesso</label>
                            <select id="employee-role" name="role_id" class="form-select" required>
                                <option value="">Seleccione um perfil</option>
                                @foreach ($roles as $role)
                                    {{-- O ID identifica o perfil; as permissões são verificadas novamente no servidor. --}}
                                    <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Campos de password são exigidos apenas quando se cria uma conta nova. --}}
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
                </div>
                {{-- Cancelar volta à listagem; submeter cria o registo e gera o código automaticamente. --}}
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Criar funcionário</button>
                </div>
            </div>
        </form>
    </div>
@endsection

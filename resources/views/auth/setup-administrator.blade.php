@extends('layouts.admin.auth')

@section('title', 'Criar administrador')

@section('content')
    <div class="account-content">
        <div class="row login-wrapper m-0">
            <div class="col-lg-6 p-0">
                <div class="login-content">
                    <form method="POST" action="{{ route('setup.admin.store') }}">
                        @csrf

                        <div class="login-userset">
                            <div class="login-userheading">
                                <h3>Configuração inicial</h3>
                                <h4>Crie a primeira conta de administrador de {{ config('app.name') }}.</h4>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="name" class="form-label">Nome</label>
                                <input id="name" name="name" value="{{ old('name') }}"
                                    class="form-control" autocomplete="name" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Endereço de email</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}"
                                    class="form-control" autocomplete="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Senha</label>
                                <input id="password" name="password" type="password"
                                    class="form-control" autocomplete="new-password" required>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirmar senha</label>
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    class="form-control" autocomplete="new-password" required>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Criar administrador</button>
                            </div>
                            <p class="text-muted mt-3">
                                Este formulário fica disponível apenas até a criação do primeiro administrador.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-6 p-0">
                <div class="login-img">
                    <img src="{{ asset('build/assets/img/authentication/authentication-01.svg') }}"
                        alt="Configuração da conta">
                </div>
            </div>
        </div>
    </div>
@endsection

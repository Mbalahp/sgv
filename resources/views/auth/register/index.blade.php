@extends('layouts.admin.auth')

@section('title', 'Criar conta')

@section('content')
    <div class="account-content">
        <div class="row login-wrapper m-0">
            <div class="col-lg-6 p-0">
                <div class="login-content">
                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf

                        <div class="login-userset">
                            {{-- Logótipo --}}
                          
                           

                            {{-- Título --}}
                            <div class="login-userheading">
                                <h3>Criar conta</h3>
                                <h4>Crie uma nova conta {{ config('app.name') }}</h4>
                            </div>

                            {{-- Nome --}}
                            <div class="mb-3">
                                <label class="form-label">Nome <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="text" name="name" value="{{ old('name') }}"
                                        class="form-control border-end-0" required autofocus>
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-user"></i>
                                    </span>
                                </div>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger"> *</span></label>
                                <div class="input-group">
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control border-end-0" required>
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-mail"></i>
                                    </span>
                                </div>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Palavra-passe --}}
                            <div class="mb-3">
                                <label class="form-label">Palavra-passe <span class="text-danger"> *</span></label>
                                <div class="pass-group">
                                    <input type="password" name="password" class="pass-input form-control" required>
                                    <span class="ti toggle-password ti-eye-off text-gray-9"></span>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Confirmar palavra-passe --}}
                            <div class="mb-3">
                                <label class="form-label">Confirmar palavra-passe <span class="text-danger"> *</span></label>
                                <div class="pass-group">
                                    <input type="password" name="password_confirmation" class="pass-inputs form-control"
                                        required>
                                    <span class="ti toggle-passwords ti-eye-off text-gray-9"></span>
                                </div>
                            </div>

                            {{-- Termos (validado só no navegador) --}}
                            <div class="form-login authentication-check">
                                <div class="row">
                                    <div class="col-sm-8">
                                        <div class="custom-control custom-checkbox justify-content-start">
                                            <label class="checkboxs ps-4 mb-0 pb-0 line-height-1">
                                                <input type="checkbox" name="terms" required>
                                                <span class="checkmarks"></span>Aceito os
                                                <a href="#" class="text-primary">Termos e a Privacidade</a>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Botão de registar --}}
                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Registar</button>
                            </div>

                            {{-- Voltar ao login --}}
                            <div class="signinform">
                                <h4>Já tem uma conta? <a href="{{ route('login') }}" class="hover-a">Iniciar
                                        sessão</a></h4>
                            </div>

                            <div class="form-setlogin or-text">
                                <h4>OU</h4>
                            </div>

                            {{-- Botões sociais (apenas visuais) --}}
                            <div class="mt-2">
                                <div class="d-flex align-items-center justify-content-center flex-wrap">
                                    <div class="text-center me-2 flex-fill">
                                        <a href="javascript:void(0);"
                                            class="br-10 p-2 btn btn-info d-flex align-items-center justify-content-center">
                                            <img class="img-fluid m-1"
                                                src="{{ asset('build/assets/img/icons/facebook-logo.svg') }}"
                                                alt="Facebook">
                                        </a>
                                    </div>
                                    <div class="text-center me-2 flex-fill">
                                        <a href="javascript:void(0);"
                                            class="btn btn-white br-10 p-2 border d-flex align-items-center justify-content-center">
                                            <img class="img-fluid m-1"
                                                src="{{ asset('build/assets/img/icons/google-logo.svg') }}"
                                                alt="Google">
                                        </a>
                                    </div>
                                    <div class="text-center flex-fill">
                                        <a href="javascript:void(0);"
                                            class="bg-dark br-10 p-2 btn btn-dark d-flex align-items-center justify-content-center">
                                            <img class="img-fluid m-1"
                                                src="{{ asset('build/assets/img/icons/apple-logo.svg') }}"
                                                alt="Apple">
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
                                <p>Copyright &copy; {{ date('Y') }} {{ config('app.name') }}</p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Imagem lateral --}}
            <div class="col-lg-6 p-0">
                <div class="login-img">
                    <img src="{{ asset('build/assets/img/authentication/authentication-02.svg') }}" alt="Imagem de registo">
                </div>
            </div>
        </div>
    </div>
@endsection
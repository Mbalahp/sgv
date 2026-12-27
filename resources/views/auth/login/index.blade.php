@extends('layouts.admin.auth')

@section('title', 'Iniciar sessão')

@section('content')
    <div class="account-content">
        <div class="row login-wrapper m-0">
            <div class="col-lg-6 p-0">
                <div class="login-content">
                    <form method="POST" action="{{ url('/login') }}">
                        @csrf

                        <div class="login-userset">
                            {{-- Logótipo --}}
                           
                            {{-- Título --}}
                            <div class="login-userheading">
                                <h3>Iniciar sessão</h3>
                                <h4>Aceda ao painel {{ config('app.name') }} com o seu email e palavra-passe.</h4>
                            </div>

                            {{-- Mensagem de estado (ex.: palavra-passe redefinida) --}}
                            @if (session('status'))
                                <div class="alert alert-success">{{ session('status') }}</div>
                            @endif

                            {{-- Email --}}
                            <div class="mb-3">
                                <label class="form-label">Endereço de email</label>
                                <div class="input-group">
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control border-end-0" required autofocus>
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
                                <label class="form-label">Palavra-passe</label>
                                <div class="pass-group">
                                    <input type="password" name="password" class="pass-input form-control" required>
                                    <span class="ti toggle-password ti-eye-off text-gray-9"></span>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Lembrar-me e recuperar palavra-passe --}}
                            <div class="form-login authentication-check">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="custom-control custom-checkbox">
                                            <label class="checkboxs ps-4 mb-0 pb-0 line-height-1">
                                                <input type="checkbox" name="remember" value="1">
                                                <span class="checkmarks"></span>Lembrar-me
                                            </label>
                                        </div>
                                    </div>
                                    @if (Route::has('password.request'))
                                        <div class="col-6 text-end">
                                            <a class="forgot-link" href="{{ route('password.request') }}">Esqueceu-se da
                                                palavra-passe?</a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Botão de entrar --}}
                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Entrar</button>
                            </div>

                            {{-- Criar conta (só aparece se a rota existir) --}}
                            @if (Route::has('register'))
                                <div class="signinform">
                                    <h4>Novo na nossa plataforma?<a href="{{ route('register') }}" class="hover-a">
                                            Criar uma conta</a></h4>
                                </div>
                            @endif

                            <div class="form-setlogin or-text">
                                <h4>OU</h4>
                            </div>

                            {{-- Botões sociais (apenas visuais, ainda não fazem login) --}}
                            <div class="form-sociallink">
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
                                <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
                                    <p>Copyright &copy; {{ date('Y') }} {{ config('app.name') }}</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Imagem lateral --}}
            <div class="col-lg-6 p-0">
                <div class="login-img">
                    <img src="{{ asset('build/assets/img/authentication/authentication-01.svg') }}" alt="Imagem de autenticação">
                </div>
            </div>
        </div>
    </div>
@endsection
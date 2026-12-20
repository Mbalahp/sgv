{{-- Página pública: pedido para se tornar fornecedor. --}}
@extends('layouts.site.main')
@section('title', 'Seja fornecedor')
@section('content')
    <div class="wrap">
        <nav class="breadcrumb-bz" aria-label="Caminho de navegação">
            <a href="{{ url('/') }}">Início</a>
            <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 6l6 6-6 6"></path>
            </svg>
            <span class="cur">Seja fornecedor</span>
        </nav>

        <div class="page-head">
            <p>Quer tornar-se fornecedor da nossa loja?</p>
        </div>

        <div class="contact-layout">
            <section class="panel" aria-labelledby="supplierTitle">
                <h2 class="panel-title" id="supplierTitle">Envie-nos o seu pedido</h2>

                <form method="POST" action="{{ url('/pedidoFornecedor') }}">
                    @csrf

                    <div class="form-grid">
                        <div class="field">
                            <label for="name">Nome da empresa</label>
                            <input class="form-control @error('name') is-invalid @enderror" id="name"
                                name="name" type="text" placeholder="Nome da empresa" value="{{ old('name') }}"
                                autocomplete="organization" required />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="phone">Telefone</label>
                            <input class="form-control @error('phone') is-invalid @enderror" id="phone"
                                name="phone" type="tel" placeholder="Ex.: 923 000 000" value="{{ old('phone') }}"
                                autocomplete="tel" required />
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="email">Email</label>
                            <input class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" type="email" placeholder="empresa@exemplo.com"
                                value="{{ old('email') }}" autocomplete="email" required />
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="nif">NIF</label>
                            <input class="form-control @error('nif') is-invalid @enderror" id="nif"
                                name="nif" type="text" placeholder="Número de Identificação Fiscal"
                                value="{{ old('nif') }}" required />
                            @error('nif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="address">Endereço</label>
                            <input class="form-control @error('address') is-invalid @enderror" id="address"
                                name="address" type="text" placeholder="Bairro, rua, município"
                                value="{{ old('address') }}" autocomplete="street-address" required />
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="productType">Tipo de produto</label>
                            <input class="form-control @error('productType') is-invalid @enderror" id="productType"
                                name="productType" type="text" placeholder="Ex.: electrónica, vestuário"
                                value="{{ old('productType') }}" required />
                            @error('productType')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field full">
                            <label for="message">Mensagem (opcional)</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message"
                                rows="6" placeholder="Fale-nos um pouco sobre a sua empresa e os seus produtos">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                  <button class="btn-bz btn-gold" type="submit">Enviar pedido</button>
                </form>
            </section>

            <aside class="supplier-aside" aria-hidden="true">
                <figure class="aside-card">
                    <img src="{{ asset('siteAssets/img/4.jpg') }}" alt="" loading="lazy">
                </figure>
                <figure class="aside-card">
                    <img src="{{ asset('siteAssets/img/1.jpg') }}" alt="" loading="lazy">
                </figure>
                <figure class="aside-card">
                    <img src="{{ asset('siteAssets/img/6.jpg') }}" alt="" loading="lazy">
                </figure>
            </aside>
        </div>
    </div>
@endsection
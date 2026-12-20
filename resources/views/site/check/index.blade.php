{{-- Página para o fornecedor consultar o estado do pedido. --}}
@extends('layouts.site.main')
@section('title', 'Estado do pedido')
@section('content')
    <div class="wrap">
        <nav class="breadcrumb-bz" aria-label="Caminho de navegação">
            <a href="{{ url('/home') }}">Início</a>
            <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 6l6 6-6 6"></path>
            </svg>
            <span class="cur">Estado do pedido</span>
        </nav>

        <div class="page-head">
            <h1>Estado do pedido</h1>
            <p>Consulte a resposta ao seu pedido para se tornar fornecedor da nossa loja</p>
        </div>

        <div class="cart-layout">
            {{-- Dados do pedido --}}
            <section aria-label="Dados do pedido">
                @if (session('estado') && !isset($supplier))
                    <div class="alert alert-{{ session('estado.type') }}" role="alert">{{ session('estado.text') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @isset($supplier)
                    <div class="cart-table-wrap">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th scope="col">Campo</th>
                                    <th scope="col">Detalhe</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td data-label="Campo">Código do pedido</td>
                                    <td data-label="Detalhe"><b>{{ $supplier->code }}</b></td>
                                </tr>
                                <tr>
                                    <td data-label="Campo">Empresa</td>
                                    <td data-label="Detalhe">{{ $supplier->name }}</td>
                                </tr>
                                <tr>
                                    <td data-label="Campo">NIF</td>
                                    <td data-label="Detalhe">{{ $supplier->nif }}</td>
                                </tr>
                                <tr>
                                    <td data-label="Campo">Email</td>
                                    <td data-label="Detalhe">{{ $supplier->email }}</td>
                                </tr>
                                <tr>
                                    <td data-label="Campo">Telefone</td>
                                    <td data-label="Detalhe">{{ $supplier->phone }}</td>
                                </tr>
                                <tr>
                                    <td data-label="Campo">Endereço</td>
                                    <td data-label="Detalhe">{{ $supplier->address }}</td>
                                </tr>
                                <tr>
                                    <td data-label="Campo">Tipo de produto</td>
                                    <td data-label="Detalhe">{{ $supplier->productType }}</td>
                                </tr>
                                <tr>
                                    <td data-label="Campo">Data do pedido</td>
                                    <td data-label="Detalhe">{{ $supplier->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="panel cart-empty">
                        <h2 class="panel-title">Nenhum pedido seleccionado</h2>
                        <p>Introduza o código que consta na sua ficha de registo para ver a resposta.</p>
                        <a class="btn-bz btn-gold" href="{{ route('register') }}">Fazer um pedido de fornecedor</a>
                    </div>
                @endisset
            </section>

            {{-- Pesquisa e estado --}}
            <aside class="cart-side" aria-label="Pesquisa e estado">
                <form class="coupon" method="POST" action="{{ route('estadoPedido') }}">
                    @csrf
                    <label class="visually-hidden" for="search">Código do pedido</label>
                    <input id="search" name="search" type="text" placeholder="Ex.: FORN-7K3MQ9"
                        value="{{ old('search') }}" autocomplete="off" style="text-transform:uppercase" required>
                    <button class="btn-bz btn-gold" type="submit">Consultar</button>
                </form>
                <p class="coupon-msg" role="status">O código está na ficha de registo que recebeu ao fazer o pedido.</p>

                <h2 class="side-title">Estado</h2>
                <div class="panel summary-card">
                    @isset($supplier)
                        <div class="sum-row">
                            <span>Situação</span>
                            @if ($supplier->status === 'aprovado')
                                <span class="tag tag-teal">Aprovado</span>
                            @elseif ($supplier->status === 'rejeitado')
                                <span class="tag tag-red">Rejeitado</span>
                            @else
                                <span class="tag tag-gold">Em análise</span>
                            @endif
                        </div>

                        <p>{{ $estado['text'] }}</p>

                        <a class="btn-bz btn-outline btn-block" href="{{ route('supplier.sheet', $supplier->code) }}">
                            Ver ficha de registo
                        </a>
                    @else
                        <div class="sum-row">
                            <span>Situação</span>
                            <b>—</b>
                        </div>
                        <p>Faça uma consulta para ver o estado do seu pedido.</p>
                    @endisset
                </div>
            </aside>
        </div>
    </div>
@endsection
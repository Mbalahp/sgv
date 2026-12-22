{{-- Página inicial pública da loja. --}}
@extends('layouts.site.main')
@section('title', 'Início')
@section('content')

    <!-- ===== DESTAQUES ===== -->
    <section class="hero" aria-label="Ofertas em destaque">
        <div class="wrap">
            <div class="hero-grid">
                       
               
            </div>
        </div>
    </section>

    <!-- ===== CATEGORIAS ===== -->
    <!-- ===== MAIS VENDIDOS ===== -->


    <!-- ===== DESTAQUES POR DEPARTAMENTO ===== -->
    <section class="section reveal" id="destaques" aria-label="Departamentos em destaque">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <span class="eyebrow"></span>
                    <h2></h2>
                </div>
            </div>
            <div class="spot-grid">
            </div>
        </div>
    </section>

    <!-- ===== VANTAGENS ===== -->
    <section class="benefits reveal" aria-label="Porquê comprar connosco">
        <div class="wrap">
            <div class="benefits-row">
                <div class="benefit">
                    <span class="bi" aria-hidden="true"><svg class="svg-ico" viewBox="0 0 24 24">
                            <path d="M3 6h11v9H3z"></path>
                            <path d="M14 9h4l3 3v3h-7"></path>
                            <circle cx="7" cy="18" r="1.8"></circle>
                            <circle cx="17" cy="18" r="1.8"></circle>
                        </svg></span>
                    <div>
                        <h4>Entrega rápida</h4>
                        <p>Entregamos em Luanda e arredores</p>
                    </div>
                </div>
                <div class="benefit">
                    <span class="bi" aria-hidden="true"><svg class="svg-ico" viewBox="0 0 24 24">
                            <path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"></path>
                            <path d="M9 12l2 2 4-4"></path>
                        </svg></span>
                    <div>
                        <h4>Garantia</h4>
                        <p>Produtos com garantia do fornecedor</p>
                    </div>
                </div>
                <div class="benefit">
                    <span class="bi" aria-hidden="true"><svg class="svg-ico" viewBox="0 0 24 24">
                            <path d="M3 12a9 9 0 1 0 3-6.7"></path>
                            <path d="M3 4v4h4"></path>
                        </svg></span>
                    <div>
                        <h4>Devoluções</h4>
                        <p>Troca ou devolução simples</p>
                    </div>
                </div>
                <div class="benefit">
                    <span class="bi" aria-hidden="true"><svg class="svg-ico" viewBox="0 0 24 24">
                            <path d="M4 13a8 8 0 0 1 16 0"></path>
                            <rect x="2" y="13" width="4" height="7" rx="1.5"></rect>
                            <rect x="18" y="13" width="4" height="7" rx="1.5"></rect>
                            <path d="M20 20a3 3 0 0 1-3 3h-3"></path>
                        </svg></span>
                    <div>
                        <h4>Apoio ao cliente</h4>
                        <p>Estamos aqui para ajudar</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
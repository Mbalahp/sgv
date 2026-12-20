{{-- Página inicial pública da loja. --}}
@extends('layouts.site.main')
@section('title', 'Início')
@section('content')

    <!-- ===== DESTAQUES ===== -->
    <section class="hero" aria-label="Ofertas em destaque">
        <div class="wrap">
            <div class="hero-grid">
                <div class="deal-carousel" id="dealCarousel" aria-roledescription="carrossel" aria-label="Oferta do dia">
                    <div class="deal-slide active">
                        <div class="deal-media">
                            <img src="{{ asset('siteAssets/img/hero-electronics.jpg') }}"
                                alt="Portáteis, monitores e aparelhos electrónicos em promoção">
                        </div>
                        <div class="deal-body">
                            <span class="tag tag-gold">Dias da Tecnologia</span>
                            <h2>Poupe até 40% em electrónica</h2>
                            <p>Portáteis, telemóveis, câmaras e muito mais, com preços reduzidos durante uma semana.</p>
                            <div class="deal-price">Preços a partir de <span class="big">5.000 Kz</span> <s>8.500 Kz</s>
                            </div>
                            <a class="btn-bz btn-gold" href="#maisVendidos">Ver electrónica
                                <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="deal-slide">
                        <div class="deal-media">
                            <img src="{{ asset('siteAssets/img/hero-audio.jpg') }}"
                                alt="Auscultadores e colunas portáteis">
                        </div>
                        <div class="deal-body">
                            <span class="tag tag-gold">Som de qualidade</span>
                            <h2>Áudio para o dia a dia</h2>
                            <p>Auscultadores com cancelamento de ruído, colunas portáteis e auriculares sem fios.</p>
                            <div class="deal-price">Auscultadores Aurora <span class="big">125.000 Kz</span>
                                <s>185.000 Kz</s>
                            </div>
                            <a class="btn-bz btn-gold" href="#maisVendidos">Ver áudio
                                <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="deal-slide">
                        <div class="deal-media">
                            <img src="{{ asset('siteAssets/img/hero-home.jpg') }}"
                                alt="Electrodomésticos e equipamentos para a casa">
                        </div>
                        <div class="deal-body">
                            <span class="tag tag-gold">Casa renovada</span>
                            <h2>Tudo para a sua casa</h2>
                            <p>Aspiradores robô, máquinas de café e iluminação inteligente para facilitar o seu dia.</p>
                            <div class="deal-price">Artigos para casa desde <span class="big">1.600 Kz</span></div>
                            <a class="btn-bz btn-gold" href="#destaques">Ver casa
                                <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <button class="deal-arrow prev" type="button" aria-label="Oferta anterior">
                        <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M15 6l-6 6 6 6"></path>
                        </svg>
                    </button>
                    <button class="deal-arrow next" type="button" aria-label="Oferta seguinte">
                        <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 6l6 6-6 6"></path>
                        </svg>
                    </button>
                    <div class="deal-dots" role="tablist" aria-label="Escolher oferta"></div>
                </div>

                <div class="promo-stack">
                    {{-- Cartão que dá acesso ao formulário de fornecedor --}}
                    <article class="promo-card">
                        <div class="promo-bg" aria-hidden="true">
                            <img src="{{ asset('siteAssets/img/p-phone.jpg') }}" alt="">
                        </div>
                        <div>
                            <span class="tag tag-gold">Parceiros</span>
                            <h3>Quer vender na nossa loja?</h3>
                            <p>Torne-se fornecedor e coloque os seus produtos à frente de mais clientes.</p>
                        </div>
                        <a class="btn-bz btn-gold" href="{{ url('/fornecedor/registo') }}">
                            Seja nosso fornecedor
                            <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                    </article>

                    <article class="promo-card alt">
                        <div class="promo-bg" aria-hidden="true">
                            <img src="{{ asset('siteAssets/img/p-vacuum.jpg') }}" alt="">
                        </div>
                        <div>
                            <span class="tag tag-red">Saldos</span>
                            <h3>Até 60% de desconto</h3>
                            <p>Artigos testados e com garantia a preços reduzidos. Enquanto houver stock.</p>
                        </div>
                        <a class="promo-link" href="#maisVendidos">Ver saldos
                            <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CATEGORIAS ===== -->
    <section class="catrail reveal" id="categorias" aria-label="Comprar por categoria">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Explore a loja</span>
                    <h2>Comprar por categoria</h2>
                </div>
                <a class="see-all" href="#maisVendidos">Ver todas
                    <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"></path>
                    </svg>
                </a>
            </div>
            <div class="catrail-track">
                <a class="cat-tile" href="#maisVendidos">
                    <span class="cat-ic"><svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                            <rect x="9" y="9" width="6" height="6"></rect>
                            <path d="M9 2v2M15 2v2M9 20v2M15 20v2M2 9h2M2 15h2M20 9h2M20 15h2"></path>
                        </svg></span>
                    <span class="cat-name">Electrónica</span>
                </a>
                <a class="cat-tile" href="#maisVendidos">
                    <span class="cat-ic"><svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 13v-1a8 8 0 0 1 16 0v1"></path>
                            <rect x="2" y="13" width="4" height="7" rx="1.5"></rect>
                            <rect x="18" y="13" width="4" height="7" rx="1.5"></rect>
                        </svg></span>
                    <span class="cat-name">Áudio</span>
                </a>
                <a class="cat-tile" href="#maisVendidos">
                    <span class="cat-ic"><svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="12" rx="1.5"></rect>
                            <path d="M8 20h8M12 16v4"></path>
                        </svg></span>
                    <span class="cat-name">Computadores</span>
                </a>
                <a class="cat-tile" href="#maisVendidos">
                    <span class="cat-ic"><svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 11l9-7 9 7"></path>
                            <path d="M5 10v10h14V10"></path>
                            <rect x="10" y="14" width="4" height="6"></rect>
                        </svg></span>
                    <span class="cat-name">Casa e Cozinha</span>
                </a>
                <a class="cat-tile" href="#maisVendidos">
                    <span class="cat-ic"><svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="2" y="7" width="20" height="10" rx="5"></rect>
                            <path d="M7 10v4M5 12h4"></path>
                            <circle cx="16" cy="11" r="1"></circle>
                            <circle cx="18.5" cy="13.5" r="1"></circle>
                        </svg></span>
                    <span class="cat-name">Jogos</span>
                </a>
                <a class="cat-tile" href="#maisVendidos">
                    <span class="cat-ic"><svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="7" y="2" width="10" height="20" rx="2.5"></rect>
                            <path d="M11 18h2"></path>
                        </svg></span>
                    <span class="cat-name">Telemóveis</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ===== MAIS VENDIDOS ===== -->
    <section class="section reveal" id="maisVendidos" aria-label="Mais vendidos">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Mais adicionados ao carrinho</span>
                    <h2>Mais vendidos</h2>
                    <p class="sub">Os produtos preferidos pelos nossos clientes.</p>
                </div>
                <div class="filter-tabs" role="tablist" aria-label="Filtrar por categoria">
                    <button type="button" data-filter="all" aria-selected="true">Todos</button>
                    <button type="button" data-filter="electronics" aria-selected="false">Electrónica</button>
                    <button type="button" data-filter="audio" aria-selected="false">Áudio</button>
                    <button type="button" data-filter="home" aria-selected="false">Casa</button>
                    <button type="button" data-filter="gaming" aria-selected="false">Jogos</button>
                </div>
            </div>

            <div class="pgrid">
                <article class="pcard" data-category="audio">
                    <div class="pframe">
                        <img src="{{ asset('siteAssets/img/p-headphones.jpg') }}"
                            alt="Auscultadores sem fios Aurora Studio">
                        <div class="pbadges"><span class="tag tag-red">-32%</span><span class="tag tag-teal">Mais
                                votado</span></div>
                    </div>
                    <div class="pbody">
                        <span class="pcat">Áudio</span>
                        <h3 class="pname"><a href="{{ url('/shop') }}">Auscultadores Aurora Studio com cancelamento de
                                ruído</a></h3>
                        <div class="pprice"><span class="now">125.000 Kz</span><s>185.000 Kz</s><span class="save">Poupe
                                60.000 Kz</span></div>
                        <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="button" data-add-cart
                            data-name="Auscultadores Aurora Studio">Adicionar ao carrinho</button>
                    </div>
                </article>

                <article class="pcard" data-category="electronics">
                    <div class="pframe">
                        <img src="{{ asset('siteAssets/img/p-laptop.jpg') }}" alt="Portátil Kestrel 14">
                        <div class="pbadges"><span class="tag tag-red">-18%</span></div>
                    </div>
                    <div class="pbody">
                        <span class="pcat">Computadores</span>
                        <h3 class="pname"><a href="{{ url('/shop') }}">Portátil Kestrel 14 · 16GB / 512GB SSD</a></h3>
                        <div class="pprice"><span class="now">750.000 Kz</span><s>915.000 Kz</s><span
                                class="save">Poupe 165.000 Kz</span></div>
                        <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="button" data-add-cart
                            data-name="Portátil Kestrel 14">Adicionar ao carrinho</button>
                    </div>
                </article>

                <article class="pcard" data-category="audio">
                    <div class="pframe">
                        <img src="{{ asset('siteAssets/img/p-speaker.jpg') }}" alt="Coluna portátil Boombox Mini">
                        <div class="pbadges"><span class="tag tag-red">-34%</span></div>
                    </div>
                    <div class="pbody">
                        <span class="pcat">Áudio</span>
                        <h3 class="pname"><a href="{{ url('/shop') }}">Coluna portátil Boombox Mini</a></h3>
                        <div class="pprice"><span class="now">49.000 Kz</span><s>74.000 Kz</s><span class="save">Poupe
                                25.000 Kz</span></div>
                        <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="button" data-add-cart
                            data-name="Coluna Boombox Mini">Adicionar ao carrinho</button>
                    </div>
                </article>

                <article class="pcard" data-category="electronics">
                    <div class="pframe">
                        <img src="{{ asset('siteAssets/img/p-phone.jpg') }}" alt="Telemóvel Nova S12 5G">
                        <div class="pbadges"><span class="tag tag-teal">Novo</span></div>
                    </div>
                    <div class="pbody">
                        <span class="pcat">Telemóveis</span>
                        <h3 class="pname"><a href="{{ url('/shop') }}">Telemóvel Nova S12 5G · 256GB</a></h3>
                        <div class="pprice"><span class="now">540.000 Kz</span><s>625.000 Kz</s><span class="save">Poupe
                                85.000 Kz</span></div>
                        <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="button" data-add-cart
                            data-name="Telemóvel Nova S12">Adicionar ao carrinho</button>
                    </div>
                </article>

                <article class="pcard" data-category="gaming">
                    <div class="pframe">
                        <img src="{{ asset('siteAssets/img/p-keyboard.jpg') }}"
                            alt="Teclado mecânico Clack">
                        <div class="pbadges"><span class="tag tag-red">-25%</span></div>
                    </div>
                    <div class="pbody">
                        <span class="pcat">Jogos</span>
                        <h3 class="pname"><a href="{{ url('/shop') }}">Teclado mecânico Clack RGB</a></h3>
                        <div class="pprice"><span class="now">74.000 Kz</span><s>99.000 Kz</s><span class="save">Poupe
                                25.000 Kz</span></div>
                        <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="button" data-add-cart
                            data-name="Teclado Clack">Adicionar ao carrinho</button>
                    </div>
                </article>

                <article class="pcard" data-category="gaming">
                    <div class="pframe">
                        <img src="{{ asset('siteAssets/img/p-monitor.jpg') }}" alt="Monitor gaming Vertex de 27 polegadas">
                        <div class="pbadges"><span class="tag tag-red">-20%</span></div>
                    </div>
                    <div class="pbody">
                        <span class="pcat">Jogos</span>
                        <h3 class="pname"><a href="{{ url('/shop') }}">Monitor gaming Vertex 27" 165Hz</a></h3>
                        <div class="pprice"><span class="now">232.000 Kz</span><s>290.000 Kz</s><span
                                class="save">Poupe 58.000 Kz</span></div>
                        <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="button" data-add-cart
                            data-name="Monitor Vertex 27">Adicionar ao carrinho</button>
                    </div>
                </article>

                <article class="pcard" data-category="home">
                    <div class="pframe">
                        <img src="{{ asset('siteAssets/img/p-vacuum.jpg') }}" alt="Aspirador robô Orbit">
                        <div class="pbadges"><span class="tag tag-red">-21%</span><span class="tag tag-teal">Mais
                                votado</span></div>
                    </div>
                    <div class="pbody">
                        <span class="pcat">Casa e Cozinha</span>
                        <h3 class="pname"><a href="{{ url('/shop') }}">Aspirador robô Orbit X5 com função de
                                esfregona</a></h3>
                        <div class="pprice"><span class="now">215.000 Kz</span><s>273.000 Kz</s><span
                                class="save">Poupe 58.000 Kz</span></div>
                        <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="button" data-add-cart
                            data-name="Aspirador Orbit X5">Adicionar ao carrinho</button>
                    </div>
                </article>

                <article class="pcard" data-category="home">
                    <div class="pframe">
                        <img src="{{ asset('siteAssets/img/p-coffee.jpg') }}" alt="Máquina de café Brew Master Pro">
                        <div class="pbadges"><span class="tag tag-red">-25%</span></div>
                    </div>
                    <div class="pbody">
                        <span class="pcat">Casa e Cozinha</span>
                        <h3 class="pname"><a href="{{ url('/shop') }}">Máquina de café Brew Master Pro</a></h3>
                        <div class="pprice"><span class="now">99.000 Kz</span><s>132.000 Kz</s><span class="save">Poupe
                                33.000 Kz</span></div>
                        <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="button" data-add-cart
                            data-name="Máquina de café Brew Master Pro">Adicionar ao carrinho</button>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ===== DESTAQUES POR DEPARTAMENTO ===== -->
    <section class="section reveal" id="destaques" aria-label="Departamentos em destaque">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Departamentos em destaque</span>
                    <h2>Onde estão os melhores preços</h2>
                </div>
            </div>
            <div class="spot-grid">
                <article class="spot">
                    <div class="spot-bg" aria-hidden="true">
                        <img src="{{ asset('siteAssets/img/spot-electronics.jpg') }}" alt="">
                    </div>
                    <div class="spot-body">
                        <span class="tag tag-gold">Semana da Electrónica</span>
                        <h3>Aparelhos até 85.000 Kz</h3>
                        <p>Carregadores, câmaras, tomadas inteligentes e pequenos extras que fazem a diferença.</p>
                        <a class="spot-cta" href="#maisVendidos">Ver aparelhos
                            <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                    </div>
                </article>
                <article class="spot">
                    <div class="spot-bg" aria-hidden="true">
                        <img src="{{ asset('siteAssets/img/spot-home.jpg') }}" alt="">
                    </div>
                    <div class="spot-body">
                        <span class="tag tag-teal">Casa renovada</span>
                        <h3>Cozinha e sala</h3>
                        <p>Electrodomésticos e decoração para tornar cada divisão mais prática.</p>
                        <a class="spot-cta" href="#maisVendidos">Ver casa
                            <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                    </div>
                </article>
                <article class="spot">
                    <div class="spot-bg" aria-hidden="true">
                        <img src="{{ asset('siteAssets/img/spot-audio.jpg') }}" alt="">
                    </div>
                    <div class="spot-body">
                        <span class="tag tag-red">Época do som</span>
                        <h3>Auscultadores e colunas</h3>
                        <p>Dos auriculares para o trânsito às colunas para a secretária, testados e aprovados.</p>
                        <a class="spot-cta" href="#maisVendidos">Ver áudio
                            <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </a>
                    </div>
                </article>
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
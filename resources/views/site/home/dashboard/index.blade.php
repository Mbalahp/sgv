{{-- Página inicial pública da loja. --}}
@extends('layouts.site.main')
@section('title', 'Início')
@section('content')

    <!-- ===== DESTAQUES ===== -->
    <!-- ===== HERO ===== -->
    <section class="hero" aria-label="Featured deals">
        <div class="wrap">
            <div class="hero-grid">
                <div class="deal-carousel" id="dealCarousel" aria-roledescription="carousel" aria-label="Deal of the day">
                    <div class="deal-slide active">
                        <div class="deal-media"><img src="{{ asset('siteAssets/img/art1.jpg') }}"
                                alt="A workspace with laptops, monitors and gadgets on sale"></div>
                        <div class="deal-body">

                            <h2></h2>
                            <p><br><br><br><br><br></p>
                            <div class="deal-price"><br><br><br><br><br></div>

                        </div>
                    </div>
                    <div class="deal-slide">
                        <div class="deal-media"><img src="{{ asset('siteAssets/img/art2.jpg') }}"
                                alt="Over-ear headphones and portable speakers"></div>
                        <div class="deal-body">

                            <h2></h2>
                            <p><br><br><br><br><br></p>
                            <div class="deal-price"><br><br><br><br><br></div>
                        </div>
                    </div>
                    <div class="deal-slide">
                        <div class="deal-media"><img src="{{ asset('siteAssets/img/art3.jpg') }}"
                                alt="Modern home appliances and living room gadgets"></div>
                        <div class="deal-body">

                            <h2></h2>
                            <p><br><br><br><br><br></p>
                            <div class="deal-price"><br><br><br><br><br></div>
                        </div>
                    </div>
                    <button class="deal-arrow prev" type="button" aria-label="Previous deal"><svg class="svg-ico"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M15 6l-6 6 6 6"></path>
                        </svg></button>
                    <button class="deal-arrow next" type="button" aria-label="Next deal"><svg class="svg-ico"
                            viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 6l6 6-6 6"></path>
                        </svg></button>
                    <div class="deal-dots" role="tablist" aria-label="Choose deal"></div>
                </div>

                <div class="promo-stack">
                    <article class="promo-card">
                        <div class="promo-bg" aria-hidden="true"><img src="{{ asset('siteAssets/img/art7.jpg') }}"
                                alt=""></div>
                        <div>
                            <h3></h3>
                            <p></p>
                        </div>

                    </article>
                    <article class="promo-card alt">
                        <div class="promo-bg" aria-hidden="true"><img src="{{ asset('siteAssets/img/art8.jpg') }}"
                                alt=""></div>
                        <div>
                            <h3></h3>
                            <p></p>
                        </div>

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
                    <span class="eyebrow"></span>
                    <h2></h2>
                </div>
            </div>
            <div class="catrail-track">
                {{-- Repete este bloco para cada categoria --}}
                <a class="cat-tile" href="#">
                    <span class="cat-ic"><img src="{{ asset('siteAssets/img/cat-2.jpg') }}" alt=""></span>
                    <span class="cat-name"></span>
                </a>
                <a class="cat-tile" href="#">
                    <span class="cat-ic"><img src="{{ asset('siteAssets/img/cat-3.jpg') }}" alt=""></span>
                    <span class="cat-name"></span>
                </a>
                <a class="cat-tile" href="#">
                    <span class="cat-ic"><img src="{{ asset('siteAssets/img/cat-4.jpg') }}" alt=""></span>
                    <span class="cat-name"></span>
                </a>
            </div>
        </div>
    </section>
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
                <article class="spot">
                    <div class="spot-bg" aria-hidden="true">
                        <img src="{{ asset('siteAssets/img/art4.jpg') }}" alt="">
                    </div>
                    <div class="spot-body"></div>
                </article>
                <article class="spot">
                    <div class="spot-bg" aria-hidden="true">
                        <img src="{{ asset('siteAssets/img/art5.jpg') }}" alt="">
                    </div>
                    <div class="spot-body"></div>
                </article>
                <article class="spot">
                    <div class="spot-bg" aria-hidden="true">
                        <img src="{{ asset('siteAssets/img/art6.jpg') }}" alt="">
                    </div>
                    <div class="spot-body"></div>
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

    <section class="section reveal" id="produtos" aria-label="Produtos disponíveis">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Loja online</span>
                    <h2>Produtos disponíveis</h2>
                </div>
            </div>

            <div class="pgrid shop-grid" id="shopGrid">
                @forelse ($products as $product)
                    <article class="pcard" data-price="{{ $product->sellingPrice }}">
                        <div class="pframe">
                            <a href="{{ route('site.show', $product) }}" aria-label="Ver {{ $product->name }}" target="_blank">
                                @if ($product->imagePath)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->imagePath) }}"
                                        alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <span class="pbadge">Sem imagem</span>
                                @endif
                            </a>
                            @if ($product->quantity > 0)
                                <div class="pbadges">
                                    <span class="tag tag-teal">Disponível</span>
                                </div>
                            @else
                                <div class="pbadges">
                                    <span class="tag tag-ink">Esgotado</span>
                                </div>
                            @endif
                        </div>
                        <div class="pbody">
                            <span class="pcat">{{ $product->category?->name ?? 'Produto' }}</span>
                            <h3 class="pname">
                                <a href="{{ route('site.show', $product) }}">{{ $product->name }}</a>
                            </h3>
                            <div class="rating">
                                <span class="rc">Stock: {{ rtrim(rtrim(number_format((float) $product->quantity, 3, ',', '.'), '0'), ',') }} {{ $product->unit }}</span>
                            </div>
                            <div class="pprice">
                                <span class="now">{{ number_format((float) $product->sellingPrice, 2, ',', '.') }} Kz</span>
                            </div>
                            @if ($product->quantity > 0)
                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <button class="btn-bz btn-outline btn-sm btn-block add-cart" type="submit">
                                        Adicionar ao carrinho
                                    </button>
                                </form>
                            @else
                                <button class="btn-bz btn-ghost btn-sm btn-block add-cart" type="button" disabled>
                                    Indisponível
                                </button>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="shop-empty">
                        <p>Não há produtos disponíveis de momento.</p>
                    </div>
                @endforelse
            </div>

            @if ($products->hasPages())
                <div class="pager">{{ $products->links() }}</div>
            @endif
        </div>
    </section>

@endsection

{{-- View da página inicial pública. --}}
@extends('layouts.site.main')
@section('title', 'BigBoost')
@section('content')
<!-- feature section start -->
<section class="upper-part">
    <div class="container">
        <!--
        <div class="row partition">
            <div class="col-xl-4 col-lg-6 col-md-12">
                <div class="blog-box blog-pattern">
                    <div class="blog-white feature-sec">
                        <h2 class="title">nossas ofertas em destaque</h2>
                        <div class="feature-block">
                            <div class="media">
                                <a href="#"><img class="me-3  img-fluid" src="{{ asset('siteAssets') }}/images/featured/featured1.jpg"  alt="Imagem ilustrativa"></a>
                                <div class="media-body">
                                    <a href="#"><h5>economize 30%</h5></a>
                                </div>
                            </div>
                            <div class="media">
                                <a href="#"><img class="me-3  img-fluid" src="{{ asset('siteAssets') }}/images/featured/featured2.jpg" alt="Imagem ilustrativa"></a>
                                <div class="media-body">
                                    <a href="#"><h5>por apenas $99</h5></a>
                                </div>
                            </div>
                        </div>
                        <div class="feature-block">
                            <div class="media">
                                <a href="#"><img class="me-3  img-fluid" src="{{ asset('siteAssets') }}/images/featured/featured3.jpg"  alt="Imagem ilustrativa"></a>
                                <div class="media-body">
                                    <a href="#"><h5>economize 20%</h5></a>
                                </div>
                            </div>
                            <div class="media">
                                <a href="#"><img class="me-3  img-fluid" src="{{ asset('siteAssets') }}/images/featured/featured4.jpg" alt="Imagem ilustrativa"></a>
                                <div class="media-body">
                                    <a href="#"><h5>entrega em 2 dias</h5></a>
                                </div>
                            </div>
                        </div>
                        <div class="feature-block">
                            <div class="media">
                                <a href="#"><img class="me-3  img-fluid" src="{{ asset('siteAssets') }}/images/featured/featured5.jpg"  alt="Imagem ilustrativa"></a>
                                <div class="media-body">
                                    <a href="#"><h5>60% de desconto</h5></a>
                                </div>
                            </div>
                            <div class="media">
                                <a href="#"><img class="me-3  img-fluid" src="{{ asset('siteAssets') }}/images/featured/featured6.jpg" alt="Imagem ilustrativa"></a>
                                <div class="media-body">
                                    <a href="#"><h5>20% de desconto em brinquedos</h5></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-12 order-lg-1 order-xl-0">
                <div class="blog-box blog-pattern">
                    <div class="blog-white review-sec">
                        <h2 class="title">o que dizem os clientes</h2>
                        <div class="slide-1">
                            <div>
                                <div class="review-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/testimonial/1.jpg"  alt="Imagem ilustrativa">
                                        <div class="icon"><i class="fa fa-quote-left" aria-hidden="true"></i></div>
                                        <div class="media-body">
                                            <h6>Mark Jecno</h6>
                                            <p>Uma compra segura e uma experiência simples fazem toda a diferença para os nossos clientes.</p>
                                        </div>
                                    </div>
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/testimonial/2.jpg"  alt="Imagem ilustrativa">
                                        <div class="icon"><i class="fa fa-quote-left" aria-hidden="true"></i></div>
                                        <div class="media-body">
                                            <h6>Lara Oprt</h6>
                                            <p>Diversos pacotes de edicao para e web pagina editores agora usam Lorem Ipsum como seu padrao modelo texto, e um buscar por texto.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="review-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/testimonial/1.jpg"  alt="Imagem ilustrativa">
                                        <div class="icon"><i class="fa fa-quote-left" aria-hidden="true"></i></div>
                                        <div class="media-body">
                                            <h6>Mark Jecno</h6>
                                            <p>Uma compra segura e uma experiência simples fazem toda a diferença para os nossos clientes.</p>
                                        </div>
                                    </div>
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/testimonial/2.jpg"  alt="Imagem ilustrativa">
                                        <div class="icon"><i class="fa fa-quote-left" aria-hidden="true"></i></div>
                                        <div class="media-body">
                                            <h6>Lara Oprt</h6>
                                            <p>Diversos pacotes de edicao para e web pagina editores agora usam Lorem Ipsum como seu padrao modelo texto, e um buscar por texto.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6 col-md-12">
                <div class="blog-box blog-pattern">
                    <div class="blog-white product-sec">
                        <h2 class="title">voce pode gostar</h2>
                        <div class="slide-1">
                            <div>
                                <div class="product-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/may-like/1.jpg"  alt="Imagem ilustrativa">
                                        <div class="media-body">
                                            <div>
                                                <h5>cartao de memoria</h5>
                                                <p>965 produtos</p>
                                            </div>
                                            <a href="#" class="btn btn-solid btn-solid-sm">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/may-like/2.jpg"  alt="Imagem ilustrativa">
                                        <div class="media-body">
                                            <div>
                                                <h5>relogio</h5>
                                                <p>265 produtos</p>
                                            </div>
                                            <a href="#" class="btn btn-solid btn-solid-sm">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/may-like/3.jpg"  alt="Imagem ilustrativa">
                                        <div class="media-body">
                                            <div>
                                                <h5>impressora</h5>
                                                <p>653 produtos</p>
                                            </div>
                                            <a href="#" class="btn btn-solid btn-solid-sm">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/may-like/4.jpg"  alt="Imagem ilustrativa">
                                        <div class="media-body">
                                            <div>
                                                <h5>livros</h5>
                                                <p>4965 produtos</p>
                                            </div>
                                            <a href="#" class="btn btn-solid btn-solid-sm">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="product-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/may-like/1.jpg"  alt="Imagem ilustrativa">
                                        <div class="media-body">
                                            <div>
                                                <h5>cartao de memoria</h5>
                                                <p>965 produtos</p>
                                            </div>
                                            <a href="#" class="btn btn-solid btn-solid-sm">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/may-like/2.jpg"  alt="Imagem ilustrativa">
                                        <div class="media-body">
                                            <div>
                                                <h5>relogio</h5>
                                                <p>265 produtos</p>
                                            </div>
                                            <a href="#" class="btn btn-solid btn-solid-sm">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/may-like/3.jpg"  alt="Imagem ilustrativa">
                                        <div class="media-body">
                                            <div>
                                                <h5>impressora</h5>
                                                <p>653 produtos</p>
                                            </div>
                                            <a href="#" class="btn btn-solid btn-solid-sm">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="product-block">
                                    <div class="media">
                                        <img class="me-3" src="{{ asset('siteAssets') }}/images/may-like/4.jpg"  alt="Imagem ilustrativa">
                                        <div class="media-body">
                                            <div>
                                                <h5>livros</h5>
                                                <p>4965 produtos</p>
                                            </div>
                                            <a href="#" class="btn btn-solid btn-solid-sm">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
-->
<!-- feature section end -->


<!-- banner section start -->

<!-- banner section start -->


<!-- tab section start -->
<section class="section-b-space tab-layout1 ratio_square">
    <div class="theme-tab">
        <div class="drop-shadow">
            <div class="left-shadow">
                <img src="{{ asset('siteAssets') }}/images/left.png" alt="" class=" img-fluid">
            </div>
            <div class="right-shadow">
                <img src="{{ asset('siteAssets') }}/images/right.png" alt="" class=" img-fluid">
            </div>
        </div>
        <ul class="tabs">
            <li class="current">
                <a href="#">mais avaliados</a>
            </li>
            <li class="">
                <a href="#">em promoção</a>
            </li>
            <li class="">
                <a href="#">30% off</a>
            </li>
            <li class="">
                <a href="#">mais populares</a>
            </li>
            <li class="">
                <a href="#">popular</a>
            </li>
        </ul>
        <div class="tab-content-cls">
            <div id="tab-1" class="tab-content active default" >
                <div class="container">
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/20.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/15.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/11.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/19.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/22.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/27.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tab-2" class="tab-content" >
                <div class="container">
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/20.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/11.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/19.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/22.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/15.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/27.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tab-3" class="tab-content" >
                <div class="container">
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/11.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/19.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/22.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/20.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/15.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/27.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tab-4" class="tab-content" >
                <div class="container">
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/20.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/11.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/19.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/22.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/27.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/15.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="tab-5" class="tab-content" >
                <div class="container">
                    <div class="row border-row1">
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/2.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/6.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/3.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/20.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/10.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/15.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/8.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/11.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/19.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/22.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/27.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="lable-wrapper">
                                        <span class="lable1">novo</span>
                                        <span class="lable2">promocao</span>
                                    </div>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4 col-6 p-0">
                            <div class="product-box">
                                <div class="img-block">
                                    <a href="#"><img src="{{ asset('siteAssets') }}/images/product/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    <div class="cart-details">
                                        <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                        <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                    </div>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <a href="#"><h6>richard mcClintock</h6></a>
                                    <h5>$963.00</h5>
                                </div>
                                <div class="addtocart_box">
                                    <div class="addtocart_detail">
                                        <div>
                                            <div class="color">
                                                <h5>cor</h5>
                                                <ul class="color-variant">
                                                    <li class="light-purple active"></li>
                                                    <li class="theme-blue"></li>
                                                    <li class="theme-color"></li>
                                                </ul>
                                            </div>
                                            <div class="size">
                                                <h5>tamanho</h5>
                                                <ul class="size-box">
                                                    <li class="active">PP</li>
                                                    <li>P</li>
                                                    <li>M</li>
                                                    <li>P</li>
                                                    <li>GG</li>
                                                </ul>
                                            </div>
                                            <div class="addtocart_btn">
                                                <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="close-cart">
                                        <i class="fa fa-times" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- tab section start -->


<!-- Category section start -->
<section class="category no-arrow">
    <div class="container">
        <div class="category-6">
            <div>
                <div class="category-block">
                    <img src="{{ asset('siteAssets') }}/images/category/layout-1/fashion.png" alt="">
                    <div class="category-content">
                        <h6>20% off</h6>
                        <h5>moda</h5>
                        <a href="#" class="btn btn-solid btn-solid-sm">visualizacao mais</a>
                    </div>
                </div>
            </div>
            <div>
                <div class="category-block">
                    <img src="{{ asset('siteAssets') }}/images/category/layout-1/mobile.png" alt="">
                    <div class="category-content">
                        <h6>-10% off</h6>
                        <h5>celular</h5>
                        <a href="#" class="btn btn-solid btn-solid-sm">visualizacao mais</a>
                    </div>
                </div>
            </div>
            <div>
                <div class="category-block">
                    <img src="{{ asset('siteAssets') }}/images/category/layout-1/furniture.png" alt="">
                    <div class="category-content">
                        <h6>30% off</h6>
                        <h5>moveis</h5>
                        <a href="#" class="btn btn-solid btn-solid-sm">visualizacao mais</a>
                    </div>
                </div>
            </div>
            <div>
                <div class="category-block">
                    <img src="{{ asset('siteAssets') }}/images/category/layout-1/light.png" alt="">
                    <div class="category-content">
                        <h6>promocao</h6>
                        <h5>light</h5>
                        <a href="#" class="btn btn-solid btn-solid-sm">visualizacao mais</a>
                    </div>
                </div>
            </div>
            <div>
                <div class="category-block">
                    <img src="{{ asset('siteAssets') }}/images/category/layout-1/bag.png" alt="">
                    <div class="category-content">
                        <h6>-5% off</h6>
                        <h5>bag</h5>
                        <a href="#" class="btn btn-solid btn-solid-sm">visualizacao mais</a>
                    </div>
                </div>
            </div>
            <div>
                <div class="category-block">
                    <img src="{{ asset('siteAssets') }}/images/category/layout-1/razer.png" alt="">
                    <div class="category-content">
                        <h6>$99</h6>
                        <h5>razer</h5>
                        <a href="#" class="btn btn-solid btn-solid-sm">visualizacao mais</a>
                    </div>
                </div>
            </div>
            <div>
                <div class="category-block">
                    <img src="{{ asset('siteAssets') }}/images/category/layout-1/razer.png" alt="">
                    <div class="category-content">
                        <h6>$99</h6>
                        <h5>razer</h5>
                        <a href="#" class="btn btn-solid btn-solid-sm">visualizacao mais</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Category section end -->


<!-- Category banner section start -->
<section class="ratio_45">
    <div class="container">
        <div class="row partition-3">
            <div class="col-md-4">
                <a href="#">
                    <div class="collection-banner p-left">
                        <div class="img-part">
                            <img src="{{ asset('siteAssets') }}/images/banner/1.jpg" class=" img-fluid bg-img" alt="">
                        </div>
                        <div class="contain-banner banner-3">
                            <div>
                                <div class="banner-deal">
                                    <h6>save 10% off</h6>
                                </div>
                                <h3>leather bag</h3>
                                <h6>comprar agora</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#">
                    <div class="collection-banner p-left">
                        <div class="img-part">
                            <img src="{{ asset('siteAssets') }}/images/banner/2.jpg" class=" img-fluid bg-img" alt="">
                        </div>
                        <div class="contain-banner banner-3">
                            <div>
                                <div class="banner-deal">
                                    <h6>-50% off</h6>
                                </div>
                                <h3>esportes shoes</h3>
                                <h6>comprar agora</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="#">
                    <div class="collection-banner p-left">
                        <div class="img-part">
                            <img src="{{ asset('siteAssets') }}/images/banner/3.jpg" class=" img-fluid bg-img" alt="">
                        </div>
                        <div class="contain-banner banner-3">
                            <div>
                                <div class="banner-deal">
                                    <h6>frete gratis</h6>
                                </div>
                                <h3>mac livro</h3>
                                <h6>comprar agora</h6>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- Category banner section end -->


<!-- Product slider section start -->
<section class="section-b-space slider-section">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-5 ratio_asos">
                <div class="deal-box">
                    <div >
                        <h2 class="title">oferta do dia</h2>
                        <div class="slide-1 border-0">
                            <div>
                                <div class="product">
                                    <div>
                                        <a href="#"><img src="{{ asset('siteAssets') }}/images/product/p-1.jpg" class=" img-fluid bg-img" alt=""></a>
                                    </div>
                                    <div>
                                        <div class="timer">
                                            <p id="demo"></p>
                                        </div>
                                        <a href="#"><p>Usam Lorem Ipsum como seu padrao modelo texto,</p></a>
                                        <h5>$63.00 <del>$70.55</del></h5>
                                        <div class="add-btn">
                                            <a href="javascript:void(0)" class="btn btn-outline" tabindex="0">comprar agora</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="product">
                                    <div>
                                        <img src="{{ asset('siteAssets') }}/images/product/p-1.jpg" class=" img-fluid bg-img" alt="">
                                    </div>
                                    <div class="timer">
                                        <p id="demo1"></p>
                                    </div>
                                    <a href="#"><p>Usam Lorem Ipsum como seu padrao modelo texto,</p></a>
                                    <h5>$63.00 <del>$70.55</del></h5>
                                    <div class="add-btn">
                                        <a href="javascript:void(0)" class="btn btn-outline" tabindex="0">comprar agora</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 side-banner side-banner1 pe-0 d-none d-xl-block">
                <a href="#"><img src="{{ asset('siteAssets') }}/images/side-banner.jpg" alt="" class=" img-fluid "></a>
            </div>
            <div class="col-xl-6 col-lg-7 ps-0 padding-cls ratio_square">
                <div class="tab-head">
                    <h2 class="title">última chance para comprar</h2>
                </div>
                <div class="slider-3">
                    <div>
                        <div class="product-box">
                            <div class="img-block">
                                <a href="#"><img src="{{ asset('siteAssets') }}/images/product/31.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                                <div class="add-btn">
                                    <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="#"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="addtocart_box">
                                <div class="addtocart_detail">
                                    <div>
                                        <div class="color">
                                            <h5>cor</h5>
                                            <ul class="color-variant">
                                                <li class="light-purple active"></li>
                                                <li class="theme-blue"></li>
                                                <li class="theme-color"></li>
                                            </ul>
                                        </div>
                                        <div class="size">
                                            <h5>tamanho</h5>
                                            <ul class="size-box">
                                                <li class="active">PP</li>
                                                <li>P</li>
                                                <li>M</li>
                                                <li>P</li>
                                                <li>GG</li>
                                            </ul>
                                        </div>
                                        <div class="addtocart_btn">
                                            <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="close-cart">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="product-box">
                            <div class="img-block">
                                <a href="#"><img src="{{ asset('siteAssets') }}/images/product/1.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="lable-wrapper">
                                    <span class="lable1">novo</span>
                                    <span class="lable2">promocao</span>
                                </div>
                                <div class="cart-details">
                                    <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                                <div class="add-btn">
                                    <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="#"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="addtocart_box">
                                <div class="addtocart_detail">
                                    <div>
                                        <div class="color">
                                            <h5>cor</h5>
                                            <ul class="color-variant">
                                                <li class="light-purple active"></li>
                                                <li class="theme-blue"></li>
                                                <li class="theme-color"></li>
                                            </ul>
                                        </div>
                                        <div class="size">
                                            <h5>tamanho</h5>
                                            <ul class="size-box">
                                                <li class="active">PP</li>
                                                <li>P</li>
                                                <li>M</li>
                                                <li>P</li>
                                                <li>GG</li>
                                            </ul>
                                        </div>
                                        <div class="addtocart_btn">
                                            <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="close-cart">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="product-box">
                            <div class="img-block">
                                <a href="#"><img src="{{ asset('siteAssets') }}/images/product/29.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                                <div class="add-btn">
                                    <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="#"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="addtocart_box">
                                <div class="addtocart_detail">
                                    <div>
                                        <div class="color">
                                            <h5>cor</h5>
                                            <ul class="color-variant">
                                                <li class="light-purple active"></li>
                                                <li class="theme-blue"></li>
                                                <li class="theme-color"></li>
                                            </ul>
                                        </div>
                                        <div class="size">
                                            <h5>tamanho</h5>
                                            <ul class="size-box">
                                                <li class="active">PP</li>
                                                <li>P</li>
                                                <li>M</li>
                                                <li>P</li>
                                                <li>GG</li>
                                            </ul>
                                        </div>
                                        <div class="addtocart_btn">
                                            <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="close-cart">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="product-box">
                            <div class="img-block">
                                <a href="#"><img src="{{ asset('siteAssets') }}/images/product/27.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                                <div class="add-btn">
                                    <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="#"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="addtocart_box">
                                <div class="addtocart_detail">
                                    <div>
                                        <div class="color">
                                            <h5>cor</h5>
                                            <ul class="color-variant">
                                                <li class="light-purple active"></li>
                                                <li class="theme-blue"></li>
                                                <li class="theme-color"></li>
                                            </ul>
                                        </div>
                                        <div class="size">
                                            <h5>tamanho</h5>
                                            <ul class="size-box">
                                                <li class="active">PP</li>
                                                <li>P</li>
                                                <li>M</li>
                                                <li>P</li>
                                                <li>GG</li>
                                            </ul>
                                        </div>
                                        <div class="addtocart_btn">
                                            <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="close-cart">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="product-box">
                            <div class="img-block">
                                <a href="#"><img src="{{ asset('siteAssets') }}/images/product/25.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                                <div class="add-btn">
                                    <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="#"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="addtocart_box">
                                <div class="addtocart_detail">
                                    <div>
                                        <div class="color">
                                            <h5>cor</h5>
                                            <ul class="color-variant">
                                                <li class="light-purple active"></li>
                                                <li class="theme-blue"></li>
                                                <li class="theme-color"></li>
                                            </ul>
                                        </div>
                                        <div class="size">
                                            <h5>tamanho</h5>
                                            <ul class="size-box">
                                                <li class="active">PP</li>
                                                <li>P</li>
                                                <li>M</li>
                                                <li>P</li>
                                                <li>GG</li>
                                            </ul>
                                        </div>
                                        <div class="addtocart_btn">
                                            <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="close-cart">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="product-box">
                            <div class="img-block">
                                <a href="#"><img src="{{ asset('siteAssets') }}/images/product/23.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                                <div class="add-btn">
                                    <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="#"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="addtocart_box">
                                <div class="addtocart_detail">
                                    <div>
                                        <div class="color">
                                            <h5>cor</h5>
                                            <ul class="color-variant">
                                                <li class="light-purple active"></li>
                                                <li class="theme-blue"></li>
                                                <li class="theme-color"></li>
                                            </ul>
                                        </div>
                                        <div class="size">
                                            <h5>tamanho</h5>
                                            <ul class="size-box">
                                                <li class="active">PP</li>
                                                <li>P</li>
                                                <li>M</li>
                                                <li>P</li>
                                                <li>GG</li>
                                            </ul>
                                        </div>
                                        <div class="addtocart_btn">
                                            <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="close-cart">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="product-box">
                            <div class="img-block">
                                <a href="#"><img src="{{ asset('siteAssets') }}/images/product/21.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                                <div class="add-btn">
                                    <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="#"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="addtocart_box">
                                <div class="addtocart_detail">
                                    <div>
                                        <div class="color">
                                            <h5>cor</h5>
                                            <ul class="color-variant">
                                                <li class="light-purple active"></li>
                                                <li class="theme-blue"></li>
                                                <li class="theme-color"></li>
                                            </ul>
                                        </div>
                                        <div class="size">
                                            <h5>tamanho</h5>
                                            <ul class="size-box">
                                                <li class="active">PP</li>
                                                <li>P</li>
                                                <li>M</li>
                                                <li>P</li>
                                                <li>GG</li>
                                            </ul>
                                        </div>
                                        <div class="addtocart_btn">
                                            <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="close-cart">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div class="product-box">
                            <div class="img-block">
                                <a href="#"><img src="{{ asset('siteAssets') }}/images/product/19.jpg" class=" img-fluid bg-img" alt=""></a>
                                <div class="cart-details">
                                    <button title="Adicionar aos favoritos"><i class="ti-heart" aria-hidden="true"></i></button>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#quick-view"  title="Visualizacao rapida"><i class="ti-search" aria-hidden="true"></i></a>
                                    <a href="#"  title="Comparar"><i class="ti-reload" aria-hidden="true"></i></a>
                                </div>
                                <div class="add-btn">
                                    <a href="javascript:void(0)" class="btn btn-outline addcart-box" tabindex="0">compra rapida</a>
                                </div>
                            </div>
                            <div class="product-info">
                                <a href="#"><h6>richard mcClintock</h6></a>
                                <h5>$963.00</h5>
                            </div>
                            <div class="addtocart_box">
                                <div class="addtocart_detail">
                                    <div>
                                        <div class="color">
                                            <h5>cor</h5>
                                            <ul class="color-variant">
                                                <li class="light-purple active"></li>
                                                <li class="theme-blue"></li>
                                                <li class="theme-color"></li>
                                            </ul>
                                        </div>
                                        <div class="size">
                                            <h5>tamanho</h5>
                                            <ul class="size-box">
                                                <li class="active">PP</li>
                                                <li>P</li>
                                                <li>M</li>
                                                <li>P</li>
                                                <li>GG</li>
                                            </ul>
                                        </div>
                                        <div class="addtocart_btn">
                                            <a href="javascript:void(0)"  data-bs-toggle="modal" class="closeCartbox" data-bs-target="#addtocart" tabindex="0">adicionar ao carrinho</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="close-cart">
                                    <i class="fa fa-times" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product slider section end -->


<!-- banner section start -->

<!-- banner section end -->


<!-- detail section start -->

<!-- detail section end -->


<!-- logo section start -->

<!-- logo section end -->



@endsection

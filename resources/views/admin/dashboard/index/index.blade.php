@extends('layouts.main')
@section('title', 'index')
@section('content')
    <div class="content">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2">
            <div class="mb-3">
                <h1 class="mb-1">Admin</h1>
            </div>
            <div class="input-icon-start position-relative mb-3">
                <span class="input-icon-addon fs-16 text-gray-9">
                    <i class="ti ti-calendar"></i>
                </span>
                <input type="text" class="form-control date-range bookingrange" placeholder="Pesquisar produto">
            </div>
        </div>
        <div class="row">
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card bg-primary sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center">
                        <span class="sale-icon bg-white text-primary">
                            <i class="ti ti-file-text fs-24"></i>
                        </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Total de Vendas</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">0Kz</h4>
                                <span class="badge badge-soft-primary"><i class="ti ti-arrow-up me-1"></i>0%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card bg-secondary sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center">
                        <span class="sale-icon bg-white text-secondary">
                            <i class="ti ti-repeat fs-24"></i>
                        </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Devoluções de Vendas</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">0Kz</h4>
                                <span class="badge badge-soft-danger"><i class="ti ti-arrow-down me-1"></i>0%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card bg-teal sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center">
                        <span class="sale-icon bg-white text-teal">
                            <i class="ti ti-gift fs-24"></i>
                        </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Total de Compras</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">0Kz</h4>
                                <span class="badge badge-soft-success"><i class="ti ti-arrow-up me-1"></i>0%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card bg-info sale-widget flex-fill">
                    <div class="card-body d-flex align-items-center">
                        <span class="sale-icon bg-white text-info">
                            <i class="ti ti-brand-pocket fs-24"></i>
                        </span>
                        <div class="ms-2">
                            <p class="text-white mb-1">Devoluções de Compras</p>
                            <div class="d-inline-flex align-items-center flex-wrap gap-2">
                                <h4 class="text-white">0Kz</h4>
                                <span class="badge badge-soft-success"><i class="ti ti-arrow-up me-1"></i>0%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">

            <!-- Profit -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                            <div>
                                <h4 class="mb-1">0Kz</h4>
                                <p>Lucro</p>
                            </div>
                            <span class="revenue-icon bg-cyan-transparent text-cyan">
                                <i class="fa-solid fa-layer-group fs-16"></i>
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0"><span class="fs-13 fw-bold text-success">0%</span> face ao mês anterior</p>
                            <a href="profit-and-loss.html" class="text-decoration-underline fs-13 fw-medium">Ver Tudo</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Profit -->

            <!-- Invoice -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                            <div>
                                <h4 class="mb-1">0Kz</h4>
                                <p>Facturas por Receber</p>
                            </div>
                            <span class="revenue-icon bg-teal-transparent text-teal">
                                <i class="ti ti-chart-pie fs-16"></i>
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0"><span class="fs-13 fw-bold text-success">0%</span> face ao mês anterior</p>
                            <a href="invoice-report.html" class="text-decoration-underline fs-13 fw-medium">Ver Tudo</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Invoice -->

            <!-- Expenses -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                            <div>
                                <h4 class="mb-1">0Kz</h4>
                                <p>Total de Despesas</p>
                            </div>
                            <span class="revenue-icon bg-orange-transparent text-orange">
                                <i class="ti ti-lifebuoy fs-16"></i>
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0"><span class="fs-13 fw-bold text-success">0%</span> face ao mês anterior</p>
                            <a href="expense-list.html" class="text-decoration-underline fs-13 fw-medium">Ver Tudo</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Expenses -->

            <!-- Returns -->
            <div class="col-xl-3 col-sm-6 col-12 d-flex">
                <div class="card revenue-widget flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                            <div>
                                <h4 class="mb-1">0Kz</h4>
                                <p>Pagamentos Devolvidos</p>
                            </div>
                            <span class="revenue-icon bg-indigo-transparent text-indigo">
                                <i class="ti ti-hash fs-16"></i>
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0"><span class="fs-13 fw-bold text-danger">0%</span> face ao mês anterior</p>
                            <a href="sales-report.html" class="text-decoration-underline fs-13 fw-medium">Ver Tudo</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Returns -->

        </div>

        <div class="row">

            <!-- Sales & Purchase -->
          
            <!-- /Sales & Purchase -->

            <!-- Top Selling Products -->
                 <!--
            <div class="col-xxl-4 col-xl-5 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-info fs-16 me-2"><i class="ti ti-info-circle"></i></span>
                            <h5 class="card-title mb-0">Informação Geral</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="info-item border bg-light p-3 text-center">
                                    <div class="mb-2 text-info fs-24">
                                        <i class="ti ti-user-check"></i>
                                    </div>
                                    <p class="mb-1">Fornecedores</p>
                                    <h5>0</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item border bg-light p-3 text-center">
                                    <div class="mb-2 text-orange fs-24">
                                        <i class="ti ti-users"></i>
                                    </div>
                                    <p class="mb-1">Cliente</p>
                                    <h5>0</h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item border bg-light p-3 text-center">
                                    <div class="mb-2 text-teal fs-24">
                                        <i class="ti ti-shopping-cart"></i>
                                    </div>
                                    <p class="mb-1">Encomendas</p>
                                    <h5>0</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer pb-sm-0">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <h5>Visão Geral dos Clientes</h5>
                            <div class="dropdown dropdown-wraper">
                                <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-calendar me-1"></i>Hoje
                                </a>
                                <ul class="dropdown-menu p-3">
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Hoje</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Semanal</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item">Mensal</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-sm-5">
                                <div id="customer-chart"></div>
                            </div>
                            <div class="col-sm-7">
                                <div class="row gx-0">
                                    <div class="col-sm-6">
                                        <div class="text-center border-end">
                                            <h2 class="mb-1">0</h2>
                                            <p class="text-orange mb-2">Novos</p>
                                            <span class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                    class="ti ti-arrow-up-left me-1"></i>0%</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="text-center">
                                            <h2 class="mb-1">0</h2>
                                            <p class="text-teal mb-2">Recorrentes</p>
                                            <span class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                    class="ti ti-arrow-up-left me-1"></i>0%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
-->
            <!-- Top Selling Products -->
            <div class="col-xxl-4 col-md-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-pink fs-16 me-2"><i class="ti ti-box"></i></span>
                            <h5 class="card-title mb-0">Produtos Mais Vendidos</h5>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-calendar me-1"></i>Hoje
                            </a>
                            <ul class="dropdown-menu p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Hoje</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Semanal</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Mensal</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body sell-product">
                        <div class="d-flex align-items-center justify-content-between border-bottom">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Cabo de Carregamento -
                                            Lightning</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>0Kz</p>
                                        <p>0 vendas</p>
                                    </div>
                                </div>
                            </div>
                            <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center"><i
                                    class="ti ti-arrow-up-left me-1"></i>0%</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between border-bottom">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Yves Saint Eau De Parfum</a>
                                    </h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>0Kz</p>
                                        <p>0 vendas</p>
                                    </div>
                                </div>
                            </div>
                            <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center"><i
                                    class="ti ti-arrow-up-left me-1"></i>0%</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between border-bottom">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Apple Airpods 2</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>0Kz</p>
                                        <p>0 vendas</p>
                                    </div>
                                </div>
                            </div>
                            <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center"><i
                                    class="ti ti-arrow-up-left me-1"></i>0%</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between border-bottom">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Aspirador</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>0Kz</p>
                                        <p>0 vendas</p>
                                    </div>
                                </div>
                            </div>
                            <span class="badge bg-outline-danger badge-xs d-inline-flex align-items-center"><i
                                    class="ti ti-arrow-down-left me-1"></i>0%</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Samsung Galaxy S21 Fe 5g</a>
                                    </h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>0Kz</p>
                                        <p>0 vendas</p>
                                    </div>
                                </div>
                            </div>
                            <span class="badge bg-outline-success badge-xs d-inline-flex align-items-center"><i
                                    class="ti ti-arrow-up-left me-1"></i>0%</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Top Selling Products -->

            <!-- Low Stock Products -->
            <div class="col-xxl-4 col-md-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-danger fs-16 me-2"><i class="ti ti-alert-triangle"></i></span>
                            <h5 class="card-title mb-0">Produtos com Stock Baixo</h5>
                        </div>
                        <a href="low-stocks.html" class="fs-13 fw-medium text-decoration-underline">Ver Tudo</a>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Dell XPS 13</a></h6>
                                    <p class="fs-13">ID : #665814</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">Em stock</p>
                                <h6 class="text-orange fw-medium">0</h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Robot Aspirador</a></h6>
                                    <p class="fs-13">ID : #940004</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">Em stock</p>
                                <h6 class="text-orange fw-medium">0</h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">KitchenAid Stand Mixer</a></h6>
                                    <p class="fs-13">ID : #325569</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">Em stock</p>
                                <h6 class="text-orange fw-medium">0</h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Levi's Trucker Jacket</a></h6>
                                    <p class="fs-13">ID : #124588</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">Em stock</p>
                                <h6 class="text-orange fw-medium">0</h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-0">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Lay's Classic</a></h6>
                                    <p class="fs-13">ID : #365586</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">Em stock</p>
                                <h6 class="text-orange fw-medium">0</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Low Stock Products -->

            <!-- Recent Sales -->
            <!--
            <div class="col-xxl-4 col-md-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-pink fs-16 me-2"><i class="ti ti-box"></i></span>
                            <h5 class="card-title mb-0">Vendas Recentes</h5>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-calendar me-1"></i>Semanal
                            </a>
                            <ul class="dropdown-menu p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Hoje</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Semanal</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Mensal</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Apple Watch Series 9</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>Electrónica</p>
                                        <p class="text-gray-9">0Kz</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">Hoje</p>
                                <span class="badge bg-purple badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-circle-filled fs-5 me-1"></i>Em processamento</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Pulseira de Ouro</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>Moda</p>
                                        <p class="text-gray-9">0Kz</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">Hoje</p>
                                <span class="badge badge-danger badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-circle-filled fs-5 me-1"></i>Cancelada</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Edredão de Penas Parachute</a>
                                    </h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>Saúde</p>
                                        <p class="text-gray-9">0Kz</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">15 Jan 2026</p>
                                <span class="badge badge-cyan badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-circle-filled fs-5 me-1"></i>Em espera</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">YETI Rambler Tumbler</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>Desporto</p>
                                        <p class="text-gray-9">0Kz</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">12 Jan 2026</p>
                                <span class="badge bg-purple badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-circle-filled fs-5 me-1"></i>Em processamento</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-0">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fw-bold mb-1"><a href="javascript:void(0);">Osmo Genius Starter Kit</a>
                                    </h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p>Estilo de Vida</p>
                                        <p class="text-gray-9">0Kz</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="fs-13 mb-1">11 Jan 2026</p>
                                <span class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                        class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            -->
            <!-- /Recent Sales -->

        </div>

        <div class="row">
              <div class="col-xxl-4 col-md-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-primary fs-16 me-2"><i class="ti ti-shopping-cart"></i></span>
                            <h5 class="card-title mb-0">Vendas e Compras</h5>
                        </div>
                        <ul class="nav btn-group custom-btn-group">
                            <a class="btn btn-outline-light" href="javascript:void(0);">1D</a>
                            <a class="btn btn-outline-light" href="javascript:void(0);">1S</a>
                            <a class="btn btn-outline-light" href="javascript:void(0);">1M</a>
                            <a class="btn btn-outline-light" href="javascript:void(0);">3M</a>
                            <a class="btn btn-outline-light" href="javascript:void(0);">6M</a>
                            <a class="btn btn-outline-light active" href="javascript:void(0);">1A</a>
                        </ul>
                    </div>
                    <div class="card-body pb-0">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="border p-2 br-8">
                                    <p class="d-inline-flex align-items-center mb-1"><i
                                            class="ti ti-circle-filled fs-8 text-primary-300 me-1"></i>Total de Compras</p>
                                    <h4>0</h4>
                                </div>
                                <div class="border p-2 br-8">
                                    <p class="d-inline-flex align-items-center mb-1"><i
                                            class="ti ti-circle-filled fs-8 text-primary me-1"></i>Total de Vendas</p>
                                    <h4>0</h4>
                                </div>
                            </div>
                            <div id="sales-daychart"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Statics -->
             <!-- 
            <div class="col-xl-6 col-sm-12 col-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-danger fs-16 me-2"><i class="ti ti-alert-triangle"></i></span>
                            <h5 class="card-title mb-0">Estatísticas de Vendas</h5>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-calendar me-1"></i>2026
                            </a>
                            <ul class="dropdown-menu p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">2026</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">2022</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">2021</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body pb-0">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <div class="border p-2 br-8">
                                <h5 class="d-inline-flex align-items-center text-teal">0Kz<span
                                        class="badge badge-success badge-xs d-inline-flex align-items-center ms-2"><i
                                            class="ti ti-arrow-up-left me-1"></i>0%</span></h5>
                                <p>Receita</p>
                            </div>
                            <div class="border p-2 br-8">
                                <h5 class="d-inline-flex align-items-center text-orange">0Kz<span
                                        class="badge badge-danger badge-xs d-inline-flex align-items-center ms-2"><i
                                            class="ti ti-arrow-down-right me-1"></i>0%</span></h5>
                                <p>Despesa</p>
                            </div>
                        </div>
                        <div id="sales-statistics"></div>
                    </div>
                </div>
            </div>
             -->
            <!-- /Sales Statics -->

            <!-- Recent Transactions -->
             <!--
            <div class="col-xl-6 col-sm-12 col-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-orange fs-16 me-2"><i class="ti ti-flag"></i></span>
                            <h5 class="card-title mb-0">Transacções Recentes</h5>
                        </div>
                        <a href="online-orders.html" class="fs-13 fw-medium text-decoration-underline">Ver Tudo</a>
                    </div>
                    <div class="card-body p-0">
                        <ul class="nav nav-tabs nav-justified transaction-tab">
                            <li class="nav-item"><a class="nav-link active" href="#sale"
                                    data-bs-toggle="tab">Venda</a></li>
                            <li class="nav-item"><a class="nav-link" href="#purchase-transaction"
                                    data-bs-toggle="tab">Compra</a></li>
                            <li class="nav-item"><a class="nav-link" href="#quotation" data-bs-toggle="tab">Cotação</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#expenses" data-bs-toggle="tab">Despesas</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="#invoices" data-bs-toggle="tab">Facturas</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane show active" id="sale">
                                <div class="table-responsive">
                                    <table class="table table-borderless custom-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Data</th>
                                                <th>Cliente</th>
                                                <th>Estado</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>24 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6><a href="javascript:void(0);" class="fw-bold">Andrea
                                                                    Willer</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="fs-16 fw-bold text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>23 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6><a href="javascript:void(0);" class="fw-bold">Timothy
                                                                    Sandsr</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="fs-16 fw-bold text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>22 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6><a href="javascript:void(0);" class="fw-bold">Bonnie
                                                                    Rodrigues</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-pink badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Rascunho</span></td>
                                                <td class="fs-16 fw-bold text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>21 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6><a href="javascript:void(0);" class="fw-bold">Randy
                                                                    McCree</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="fs-16 fw-bold text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>21 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6><a href="javascript:void(0);" class="fw-bold">Dennis
                                                                    Anderson</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="fs-16 fw-bold text-gray-9">0Kz</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="purchase-transaction">
                                <div class="table-responsive">
                                    <table class="table table-borderless custom-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Data</th>
                                                <th>Fornecedor</th>
                                                <th>Estado</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>24 Mai 2026</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="fw-semibold">Electro Mart</a>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>23 Mai 2026</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="fw-semibold">Quantum Gadgets</a>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>22 Mai 2026</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="fw-semibold">Prime Bazaar</a>
                                                </td>
                                                <td><span
                                                        class="badge badge-cyan badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Pendente</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>21 Mai 2026</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="fw-semibold">Alpha Mobiles</a>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>21 Mai 2026</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="fw-semibold">Aesthetic Bags</a>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>28 Mai 2026</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="fw-semibold">Sigma Chairs</a>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>26 Mai 2026</td>
                                                <td>
                                                    <a href="javascript:void(0);" class="fw-semibold">A-Z Store s</a>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Concluída</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane" id="quotation">
                                <div class="table-responsive">
                                    <table class="table table-borderless custom-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Data</th>
                                                <th>Cliente</th>
                                                <th>Estado</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>24 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-medium"><a href="javascript:void(0);">Andrea
                                                                    Willer</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Enviada</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>23 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-medium"><a href="javascript:void(0);">Timothy
                                                                    Sandsr</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-warning badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Encomendada</span>
                                                </td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>22 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-medium"><a href="javascript:void(0);">Bonnie
                                                                    Rodrigues</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-cyan badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Pendente</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>21 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-medium"><a href="javascript:void(0);">Randy
                                                                    McCree</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-warning badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Encomendada</span>
                                                </td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>21 Mai 2026</td>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-medium"><a href="javascript:void(0);">Dennis
                                                                    Anderson</a></h6>
                                                            <span class="fs-13 text-orange">#114589</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Enviada</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="expenses">
                                <div class="table-responsive">
                                    <table class="table table-borderless custom-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Data</th>
                                                <th>Despesas</th>
                                                <th>Estado</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>24 Mai 2026</td>
                                                <td>
                                                    <h6 class="fw-medium"><a href="javascript:void(0);">Pagamento de
                                                            Electricidade</a></h6>
                                                    <span class="fs-13 text-orange">#EX849</span>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Aprovada</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>23 Mai 2026</td>
                                                <td>
                                                    <h6 class="fw-medium"><a href="javascript:void(0);">Pagamento de
                                                            Electricidade</a></h6>
                                                    <span class="fs-13 text-orange">#EX849</span>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Aprovada</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>22 Mai 2026</td>
                                                <td>
                                                    <h6 class="fw-medium"><a href="javascript:void(0);">Compra de Material
                                                            de Escritório</a></h6>
                                                    <span class="fs-13 text-orange">#EX848</span>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Aprovada</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>21 Mai 2026</td>
                                                <td>
                                                    <h6 class="fw-medium"><a href="javascript:void(0);">Reparação de Ar
                                                            Condicionado</a></h6>
                                                    <span class="fs-13 text-orange">#EX847</span>
                                                </td>
                                                <td><span
                                                        class="badge badge-cyan badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Pendente</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>21 Mai 2026</td>
                                                <td>
                                                    <h6 class="fw-medium"><a href="javascript:void(0);">Reunião com
                                                            Cliente</a></h6>
                                                    <span class="fs-13 text-orange">#EX846</span>
                                                </td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Aprovada</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane" id="invoices">
                                <div class="table-responsive">
                                    <table class="table table-borderless custom-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Cliente</th>
                                                <th>Vencimento</th>
                                                <th>Estado</th>
                                                <th>Valor</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-bold"><a href="javascript:void(0);">Andrea
                                                                    Willer</a></h6>
                                                            <span class="fs-13 text-orange">#INV005</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>24 Mai 2026</td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Paga</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-bold"><a href="javascript:void(0);">Timothy
                                                                    Sandsr</a></h6>
                                                            <span class="fs-13 text-orange">#INV004</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>23 Mai 2026</td>
                                                <td><span
                                                        class="badge badge-warning badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Em atraso</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-bold"><a href="javascript:void(0);">Bonnie
                                                                    Rodrigues</a></h6>
                                                            <span class="fs-13 text-orange">#INV003</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>22 Mai 2026</td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Paga</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-bold"><a href="javascript:void(0);">Randy
                                                                    McCree</a></h6>
                                                            <span class="fs-13 text-orange">#INV002</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>21 Mai 2026</td>
                                                <td><span
                                                        class="badge badge-danger badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Por pagar</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center file-name-icon">
                                                        <a href="javascript:void(0);" class="avatar avatar-md">                                                       class="img-fluid" alt="img">
                                                        </a>
                                                        <div class="ms-2">
                                                            <h6 class="fw-bold"><a href="javascript:void(0);">Dennis
                                                                    Anderson</a></h6>
                                                            <span class="fs-13 text-orange">#INV001</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>21 Mai 2026</td>
                                                <td><span
                                                        class="badge badge-success badge-xs d-inline-flex align-items-center"><i
                                                            class="ti ti-circle-filled fs-5 me-1"></i>Paga</span></td>
                                                <td class="text-gray-9">0Kz</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            -->
            <!-- /Recent Transactions -->

        </div>

        <div class="row">

            <!-- Top Customers -->
               <!-- 
            <div class="col-xxl-4 col-md-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-orange fs-16 me-2"><i class="ti ti-users"></i></span>
                            <h5 class="card-title mb-0">Melhores Clientes</h5>
                        </div>
                        <a href="customers.html" class="fs-13 fw-medium text-decoration-underline">Ver Tudo</a>
                    </div>
                    <div class="card-body">
                        <div
                            class="d-flex align-items-center justify-content-between border-bottom mb-3 pb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg flex-shrink-0">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fs-14 fw-bold mb-1"><a href="javascript:void(0);">Carlos Curran</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p class="d-inline-flex align-items-center"><i class="ti ti-map-pin me-1"></i>EUA
                                        </p>
                                        <p>0 encomendas</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5>0Kz</h5>
                            </div>
                        </div>
                        <div
                            class="d-flex align-items-center justify-content-between border-bottom mb-3 pb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg flex-shrink-0">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fs-14 fw-bold mb-1"><a href="javascript:void(0);">Stan Gaunter</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p class="d-inline-flex align-items-center"><i class="ti ti-map-pin me-1"></i>EAU
                                        </p>
                                        <p>0 encomendas</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5>0Kz</h5>
                            </div>
                        </div>
                        <div
                            class="d-flex align-items-center justify-content-between border-bottom mb-3 pb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg flex-shrink-0">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fs-14 fw-bold mb-1"><a href="javascript:void(0);">Richard Wilson</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p class="d-inline-flex align-items-center"><i
                                                class="ti ti-map-pin me-1"></i>Alemanha</p>
                                        <p>0 encomendas</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5>0Kz</h5>
                            </div>
                        </div>
                        <div
                            class="d-flex align-items-center justify-content-between border-bottom mb-3 pb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg flex-shrink-0">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fs-14 fw-bold mb-1"><a href="javascript:void(0);">Mary Bronson</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p class="d-inline-flex align-items-center"><i
                                                class="ti ti-map-pin me-1"></i>Bélgica</p>
                                        <p>0 encomendas</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5>0Kz</h5>
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center">
                                <a href="javascript:void(0);" class="avatar avatar-lg flex-shrink-0">>
                                </a>
                                <div class="ms-2">
                                    <h6 class="fs-14 fw-bold mb-1"><a href="javascript:void(0);">Annie Tremblay</a></h6>
                                    <div class="d-flex align-items-center item-list">
                                        <p class="d-inline-flex align-items-center"><i
                                                class="ti ti-map-pin me-1"></i>Gronelândia</p>
                                        <p>0 encomendas</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5>0Kz</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
             -->
            <!-- /Top Customers -->

            <!-- Top Categories -->
             <!--
            <div class="col-xxl-4 col-md-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-orange fs-16 me-2"><i class="ti ti-users"></i></span>
                            <h5 class="card-title mb-0">Principais Categorias</h5>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);"
                                class="dropdown-toggle btn btn-sm btn-white d-flex align-items-center"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-calendar me-1"></i>Semanal
                            </a>
                            <ul class="dropdown-menu p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Hoje</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Semanal</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Mensal</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-4 mb-4">
                            <div>
                                <canvas id="top-category" height="230" width="200"></canvas>
                            </div>
                            <div>
                                <div class="category-item category-primary">
                                    <p class="fs-13 mb-1">Electrónica</p>
                                    <h2 class="d-flex align-items-center">0<span
                                            class="fs-13 fw-normal text-default ms-1">Vendas</span></h2>
                                </div>
                                <div class="category-item category-orange">
                                    <p class="fs-13 mb-1">Desporto</p>
                                    <h2 class="d-flex align-items-center">0<span
                                            class="fs-13 fw-normal text-default ms-1">Vendas</span></h2>
                                </div>
                                <div class="category-item category-secondary">
                                    <p class="fs-13 mb-1">Estilo de Vida</p>
                                    <h2 class="d-flex align-items-center">0<span
                                            class="fs-13 fw-normal text-default ms-1">Vendas</span></h2>
                                </div>
                            </div>
                        </div>
                        <h6 class="mb-2">Estatísticas por Categoria</h6>
                        <div class="border br-8">
                            <div class="d-flex align-items-center justify-content-between border-bottom p-2">
                                <p class="d-inline-flex align-items-center mb-0"><i
                                        class="ti ti-square-rounded-filled text-indigo fs-8 me-2"></i>Número Total de
                                    Categorias</p>
                                <h5>0</h5>
                            </div>
                            <div class="d-flex align-items-center justify-content-between p-2">
                                <p class="d-inline-flex align-items-center mb-0"><i
                                        class="ti ti-square-rounded-filled text-orange fs-8 me-2"></i>Número Total de
                                    Produtos</p>
                                <h5>0</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            -->
            <!-- /Top Categories -->

            <!-- Order Statistics -->
                <!--
            <div class="col-xxl-4 col-md-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-inline-flex align-items-center">
                            <span class="title-icon bg-soft-indigo fs-16 me-2"><i class="ti ti-package"></i></span>
                            <h5 class="card-title mb-0">Estatísticas de Encomendas</h5>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle btn btn-sm btn-white"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ti ti-calendar me-1"></i>Semanal
                            </a>
                            <ul class="dropdown-menu p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Hoje</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Semanal</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item">Mensal</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body pb-0">
                        <div id="heat_chart"></div>
                    </div>
                </div>
            </div>
            -->
            <!-- /Order Statistics -->

        </div>

    </div>
@endsection

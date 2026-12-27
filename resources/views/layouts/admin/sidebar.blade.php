{{-- Barra lateral do layout administrativo. --}}
<div class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo active">
        <a id="toggle_btn" href="javascript:void(0);">
            <i data-feather="chevrons-left" class="feather-16"></i>
        </a>
    </div>
    <!-- /Logo -->
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="submenu-open">
                    <ul>
                        <li>
                            <a href="{{ route('admin.dashboard') }}"
                                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="ti ti-layout-grid fs-16 me-2"></i><span>Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Stock</h6>
                    <ul>
                        <li>
                            <a href="{{ route('products.index') }}"
                                class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                                <i class="ti ti-box fs-16 me-2"></i><span>Produtos</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('categories.index') }}"
                                class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                <i class="ti ti-list-details fs-16 me-2"></i><span>Categorias</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('subcategories.index') }}"
                                class="{{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                                <i class="ti ti-carousel-vertical fs-16 me-2"></i><span>Subcategorias</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="submenu-open">
                    <h6 class="submenu-hdr">Gestão</h6>
                    <ul>
                        <li>
                            <a href="{{ route('suppliers.index') }}"
                                class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                                <i class="ti ti-user-dollar fs-16 me-2"></i><span>Fornecedores</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('clients.index') }}"
                                class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">
                                <i class="ti ti-users-group fs-16 me-2"></i><span>Clientes</span>
                            </a>
                        </li>
                        <li>
                            {{-- Trocar "#" pela rota quando o módulo de funcionários existir. --}}
                            <a href="#">
                                <i class="ti ti-user fs-16 me-2"></i><span>Funcionários</span>
                            </a>
                        </li>
                         <li>
                            <a href="{{ route('sales.index') }}"
                                 class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
                                 <i class="ti ti-receipt-refund fs-16 me-2"></i><span>Vendas</span>
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('orders.index') }}"
                                 class="{{ request()->routeIs('orders.index', 'orders.show', 'orders.update') ? 'active' : '' }}">
                                 <i class="ti ti-package fs-16 me-2"></i><span>Encomendas online</span>
                             </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
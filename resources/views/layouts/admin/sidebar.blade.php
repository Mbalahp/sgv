{{-- Barra lateral do painel; cada ligação é apresentada conforme as permissões da conta autenticada. --}}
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
                        {{-- O dashboard só aparece para contas com acesso explícito à página inicial. --}}
                        @if (auth()->user()->hasPermission('dashboard.view'))
                            <li>
                                <a href="{{ route('admin.dashboard') }}"
                                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    <i class="ti ti-layout-grid fs-16 me-2"></i><span>Dashboard</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                @if (auth()->user()->hasPermission('products.view') ||
                        auth()->user()->hasPermission('categories.view') ||
                        auth()->user()->hasPermission('subcategories.view'))
                    {{-- A secção Stock só é renderizada se pelo menos um recurso puder ser consultado. --}}
                    <li class="submenu-open">
                        <h6 class="submenu-hdr">Stock</h6>
                        <ul>
                            {{-- Cada item interno tem a sua verificação para não revelar ligações sem acesso. --}}
                            @if (auth()->user()->hasPermission('products.view'))
                                <li>
                                    <a href="{{ route('products.index') }}"
                                        class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                                        <i class="ti ti-box fs-16 me-2"></i><span>Produtos</span>
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->hasPermission('categories.view'))
                                <li>
                                    <a href="{{ route('categories.index') }}"
                                        class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                                        <i class="ti ti-list-details fs-16 me-2"></i><span>Categorias</span>
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->hasPermission('subcategories.view'))
                                <li>
                                    <a href="{{ route('subcategories.index') }}"
                                        class="{{ request()->routeIs('subcategories.*') ? 'active' : '' }}">
                                        <i class="ti ti-carousel-vertical fs-16 me-2"></i><span>Subcategorias</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if (auth()->user()->hasPermission('suppliers.view') ||
                        auth()->user()->hasPermission('clients.view') ||
                        auth()->user()->hasPermission('employees.view') ||
                        auth()->user()->hasPermission('roles.view') ||
                        auth()->user()->hasPermission('activity_logs.view'))
                    {{-- Agrupa os módulos de gestão; os itens individuais continuam protegidos por permissão. --}}
                    <li class="submenu-open">
                        <h6 class="submenu-hdr">Gestão</h6>
                        <ul>
                            @if (auth()->user()->hasPermission('suppliers.view'))
                                <li>
                                    <a href="{{ route('suppliers.index') }}"
                                        class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                                        <i class="ti ti-user-dollar fs-16 me-2"></i><span>Fornecedores</span>
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->hasPermission('clients.view'))
                                <li>
                                    <a href="{{ route('clients.index') }}"
                                        class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">
                                        <i class="ti ti-users-group fs-16 me-2"></i><span>Clientes</span>
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->hasPermission('employees.view'))
                                <li>
                                    <a href="{{ route('employees.index') }}"
                                        class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
                                        <i class="ti ti-user fs-16 me-2"></i><span>Funcionários</span>
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->hasPermission('roles.view'))
                                <li>
                                    <a href="{{ route('roles.index') }}"
                                        class="{{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                        <i class="ti ti-shield-check fs-16 me-2"></i><span>Perfis de acesso</span>
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->hasPermission('activity_logs.view'))
                                <li>
                                    <a href="{{ route('activity_logs.index') }}"
                                        class="{{ request()->routeIs('activity_logs.*') ? 'active' : '' }}">
                                        <i class="ti ti-history fs-16 me-2"></i><span>Atividades</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if (auth()->user()->hasPermission('sales.view') ||
                        auth()->user()->hasPermission('sales.create') ||
                        auth()->user()->hasPermission('orders.view'))
                    <li class="submenu-open">
                        <h6 class="submenu-hdr">Vendas</h6>
                        <ul>
                            @if (auth()->user()->hasPermission('sales.view'))
                                {{-- A listagem inclui criação e histórico; sem view, oferece apenas nova venda. --}}
                                <li>
                                    <a href="{{ route('sales.index') }}"
                                        class="{{ request()->routeIs('sales.*') ? 'active' : '' }}">
                                        <i class="ti ti-receipt-refund fs-16 me-2"></i><span>Vendas</span>
                                    </a>
                                </li>
                            @elseif (auth()->user()->hasPermission('sales.create'))
                                <li>
                                    <a href="{{ route('sales.create') }}"
                                        class="{{ request()->routeIs('sales.create') ? 'active' : '' }}">
                                        <i class="ti ti-receipt-refund fs-16 me-2"></i><span>Nova venda</span>
                                    </a>
                                </li>
                            @endif
                            @if (auth()->user()->hasPermission('orders.view'))
                                {{-- A rota ativa cobre a lista e as operações de detalhe/atualização da encomenda. --}}
                                <li>
                                    <a href="{{ route('orders.index') }}"
                                        class="{{ request()->routeIs('orders.index', 'orders.show', 'orders.update') ? 'active' : '' }}">
                                        <i class="ti ti-package fs-16 me-2"></i><span>Encomendas online</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</div>
<header class="site-header">
    <div class="wrap">
        <div class="header-main">
            <button class="hact nav-toggle" id="navToggle" type="button" aria-label="Abrir menu" aria-controls="mnav"
                aria-expanded="false">
                <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 6h18M3 12h18M3 18h18"></path>
                </svg>
                <span class="hact-txt">Menu</span>
            </button>

            <form class="searchbar" role="search" onsubmit="return false;">
                <label class="visually-hidden" for="searchInput">Pesquisar produtos</label>
                <input id="searchInput" type="search"
                    placeholder="Pesquise mais de 40 000 produtos — experimente &quot;auriculares sem fios&quot;"
                    autocomplete="off">
                <button class="search-btn" type="submit" aria-label="Pesquisar">
                    <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                </button>
            </form>
           
            <div class="header-actions" style="margin-left:auto; justify-self:end;">
                <a class="hact cart" href="{{ route('cart.index') }}" aria-label="Abrir carrinho">
                    <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="9" cy="20" r="1.6"></circle>
                        <circle cx="18" cy="20" r="1.6"></circle>
                        <path d="M2 3h3l2.4 12.4a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.6L23 7H6"></path>
                    </svg>
                    <span class="hact-txt">Carrinho</span>
                    @if (count(session('cart', [])))
                        <span class="count">{{ array_sum(session('cart', [])) }}</span>
                    @endif
                </a>
                <a target="_blank" class="btn-bz btn-gold btn-sm" href="{{ route('registerForn') }}"
                    title="Registe a sua empresa como fornecedor">
                    <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 9l1-5h16l1 5"></path>
                        <path d="M4 9v11h16V9"></path>
                        <path d="M9 20v-6h6v6"></path>
                    </svg>
                    <span>Seja fornecedor</span>
                </a>
            </div>
        </div>
    </div>

    <!-- navegação por departamentos -->
    <nav class="deptnav" aria-label="Departamentos">
        <div class="wrap">
            <span class="dept-spacer"></span>
            <span class="dept-phone"></span>
        </div>
    </nav>
</header>

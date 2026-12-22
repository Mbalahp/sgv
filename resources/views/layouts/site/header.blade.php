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
                <label class="visually-hidden" for="searchCat">Pesquisar categoria</label>
                <select class="cat-select" id="searchCat">
                    <option>Todos os departamentos</option>
                    <option>Electrónica</option>
                    <option>Áudio</option>
                    <option>Computadores</option>
                    <option>Casa e Cozinha</option>
                    <option>Jogos</option>
                    <option>Wearables</option>
                    <option>Câmaras</option>
                </select>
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
            <div class="header-actions">
                <a class="hact" href="">
                    <svg class="svg-ico" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                    <span class="hact-txt">Conta</span>
                </a>
            </div>
            <div class="header-actions" style="margin-left:auto; justify-self:end;">
                <a class="btn-bz btn-gold btn-sm" href="{{ url('register') }}"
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
            <a class="dept-link" href="{{ url('home') }}">Loja</a>
            <span class="dept-spacer"></span>
            <span class="dept-phone"></span>
        </div>
    </nav>
</header>

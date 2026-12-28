<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode" @yield('html_attrs')>


<!-- Mirrored from https://dreamspos.dreamstechnologies.com/retail-pos/html/index.html by HTTrack Website Copier/3.x [XR&CO], Tue, 24 Nov 2026 19:52:32 GMT -->

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Dreams POS dashboard with sales, purchase, inventory and revenue overview for your business.">
    <meta name="keywords"
        content="inventory management, admin dashboard, bootstrap template, invoicing, estimates, business management, responsive admin, POS system">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">
    <title>@yield('title')</title>

    <script src="{{ asset('build/assets/js/theme-script.js') }}"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ url('build/assets/img/favicon.png') }}">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ url('build/assets/img/apple-touch-icon.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/css/bootstrap.min.css') }}">

    <!-- Datetimepicker CSS -->

    <!-- animation CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/css/animate.css') }}">

    <!-- Tabler Icon CSS -->
    <link rel="preload" href="{{ asset('build/assets/plugins/tabler-icons/fonts/tabler-icons.woff2?v3.34.0') }}"
        as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/tabler-icons/tabler-icons.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('build/assets/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('build/assets/plugins/flatpickr/flatpickr.min.css') }}">
    <!-- Espaço para o ícone da pesquisa e alinhamento do footer -->
    <style>
        .search-set .search-input {
            position: relative;
        }

        .search-set .search-input input.form-control {
            padding-left: 36px !important;
        }

        .search-set .search-input .btn-searchset {
            position: absolute;
            left: 12px;
            right: auto;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .page-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .page-wrapper>footer,
        .page-wrapper>.footer {
            margin-top: auto;
        }
    </style>
    <style>
        .client-search-panel {
            display: none;
        }

        .client-search-toggle:checked~.client-search-panel {
            display: block;
        }
    </style>
    @stack('styles')
</head>

<body class="@yield('body_class')">
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        @include('layouts.admin.header')
        <!-- /Header -->

        <!-- Sidebar -->
        @include('layouts.admin.sidebar')
        <!-- /Sidebar -->

        <!-- Horizontal Sidebar -->
        @include('layouts.admin.navbar')
        <!-- /Horizontal Sidebar -->

        <!-- Two Col Sidebar -->
        @include('layouts.admin.menu')
        <!-- /Two Col Sidebar -->

        <!-- Page Wrapper -->
        <div class="page-wrapper @yield('page_class')">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')

            <!-- Footer -->
            {{--   @include('layouts.admin.footer') --}}
            <!-- /Footer -->
        </div>
        <!-- /Page Wrapper -->

    </div>
    <!-- /Main Wrapper -->

    <!-- Add Stock -->
    <div class="modal fade" id="add-stock">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="page-title">
                        <h4>Add Stock</h4>
                    </div>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="https://dreamspos.dreamstechnologies.com/retail-pos/html/index.html">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Warehouse <span class="text-danger ms-1">*</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Lobar Handy</option>
                                        <option>Quaint Warehouse</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Store <span class="text-danger ms-1">*</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Selosy</option>
                                        <option>Logerro</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Responsible Person <span
                                            class="text-danger ms-1">*</span></label>
                                    <select class="select">
                                        <option>Select</option>
                                        <option>Steven</option>
                                        <option>Gravely</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="search-form mb-0">
                                    <label class="form-label">Product <span class="text-danger ms-1">*</span></label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control" placeholder="Select Product">
                                        <i data-feather="search" class="feather-search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-md btn-dark me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-md btn-primary">Add Stock</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add Stock -->

    <!-- Feather Icon JS -->
    <script src="{{ asset('build/assets/js/feather.min.js') }}"></script>

    <!-- Slimscroll JS -->
    <script src="{{ asset('build/assets/plugins/simplebar/simplebar.min.js') }}"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('build/assets/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Select2 JS -->
    <script src="{{ asset('build/assets/plugins/tom-select/js/tom-select.complete.min.js') }}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('build/assets/plugins/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('build/assets/js/daterangepicker.js') }}"></script>
    <script src="{{ asset('build/assets/js/script.js') }}"></script>

    @stack('scripts')
    {{--
        Este script liga a categoria à subcategoria nos formulários de produto.
        As subcategorias são opções HTML comuns a várias páginas. Aqui os dados
        categoria_id são usados para esconder as opções que não pertencem à
        categoria selecionada. A marca é ativada apenas depois de existir uma
        subcategoria válida, pois ela depende dessa relação.
    --}}
    <script>
        (function() {
            const categorySelect = document.getElementById('categories_id');
            const subcategorySelect = document.getElementById('subcategory_id');
            const brandInput = document.getElementById('brand');
            if (!categorySelect || !subcategorySelect) {
                return;
            }

            const subcategoryOptions = Array.from(
                subcategorySelect.querySelectorAll('option[data-category-id]')
            );

            function updateSubcategories(preserveSelection) {
                const categoryId = categorySelect.value;
                const selectedSubcategoryId = preserveSelection ? subcategorySelect.value : '';
                // Mostra somente as subcategorias que pertencem à categoria selecionada.
                const matchingSubcategories = subcategoryOptions.filter(
                    (option) => option.dataset.categoryId === categoryId
                );

                subcategorySelect.replaceChildren(new Option(
                    categoryId ? 'Selecione uma subcategoria' : 'Selecione uma categoria primeiro',
                    ''
                ));

                matchingSubcategories.forEach((option) => {
                    subcategorySelect.add(option.cloneNode(true));
                });

                subcategorySelect.disabled = categoryId === '';

                if (matchingSubcategories.some((option) => option.value === selectedSubcategoryId)) {
                    subcategorySelect.value = selectedSubcategoryId;
                }

                updateBrandAvailability();
            }

            function updateBrandAvailability() {
                if (!brandInput) {
                    return;
                }

                // A marca só fica disponível depois que uma subcategoria válida é selecionada.
                const hasSubcategory = subcategorySelect.value !== '' && !subcategorySelect.disabled;
                brandInput.disabled = !hasSubcategory;
                brandInput.required = hasSubcategory;
            }


            categorySelect.addEventListener('change', () => updateSubcategories(false));
            subcategorySelect.addEventListener('change', updateBrandAvailability);
            // Restaura a seleção ao carregar a página e aplica as regras iniciais.
            updateSubcategories(true);
        })();
    </script>

    {{--
        Este script cria automaticamente a pesquisa das tabelas administrativas.
        Um campo de pesquisa só é inserido quando a tabela estiver dentro de um
        cartão que contenha o elemento search-input. A observação do documento
        permite adicionar o campo mesmo quando o conteúdo da página muda depois
        do carregamento inicial.
    --}}
    <script>
        (function() {
            function criarCampos() {
                document.querySelectorAll('.card .search-input').forEach(function(box) {
                    const card = box.closest('.card');
                    if (box.querySelector('input') || !card || !card.querySelector('table')) return;

                    const input = document.createElement('input');
                    input.type = 'search';
                    input.className = 'form-control';
                    input.placeholder = 'Pesquisar...';
                    input.autocomplete = 'off';
                    box.prepend(input);
                });
            }

            document.addEventListener('input', function(e) {
                if (!e.target.matches('.search-input input')) return;

                const card = e.target.closest('.card');
                if (!card) return;

                const q = e.target.value.toLowerCase().trim();

                card.querySelectorAll('table tbody tr').forEach(function(tr) {
                    if (tr.cells.length === 1 && tr.cells[0].colSpan > 1) return;

                    const matches = !q || tr.textContent.toLowerCase().includes(q);
                    tr.style.display = matches ? '' : 'none';
                });
            });

            criarCampos();
            window.addEventListener('load', criarCampos);

            const observer = new MutationObserver(criarCampos);
            observer.observe(document.documentElement, {
                childList: true,
                subtree: true
            });
        })();
    </script>
    <script src="{{ asset('build/assets/plugins/apexchart/apexcharts.min.js') }}"></script>
    {{--
        Os dados do dashboard são preparados no servidor e convertidos em
        JavaScript seguro através de Illuminate\Support\Js. O endpoint separado
        permite que o gráfico atualize os valores sem recarregar a página.
    --}}
    <script>
        window.salesChartsData =
            {{ Illuminate\Support\Js::from([
                'labels' => $chartLabels ?? [],
                'sales' => $salesChartData ?? [],
                'purchases' => $purchaseChartData ?? [],
            ]) }};
        window.salesChartsEndpoint = {{ Illuminate\Support\Js::from(route('admin.dashboard.chart-data')) }};
    </script>
    {{-- O ficheiro ApexCharts recebe os dados globais definidos no bloco anterior. --}}
    <script src="{{ asset('build/assets/plugins/apexchart/chart-data.js') }}"></script>
     {{--
        Este script controla o campo quantidade dos formulários de produto.
        A unidade escolhida define o tipo de número permitido: quilograma, litro
        e metro aceitam casas decimais; as restantes unidades usam números inteiros.
        Sem unidade, o campo é ocultado e desativado para não ser enviado.
     --}}
     <script>
        (function () {
            const unidade = document.getElementById('unidade');
            const campo = document.getElementById('quantity-field');
            const label = document.getElementById('quantity-label');
            const quantidade = document.getElementById('quantity');

            // Unidades que aceitam casas decimais (ex.: 2.5 kg).
            const decimais = ['kg', 'l', 'm'];

            function actualizarQuantidade() {
                const escolhida = unidade.value;

                // Sem unidade, o campo fica escondido e não é enviado.
                campo.classList.toggle('d-none', escolhida === '');
                quantidade.disabled = escolhida === '';

                if (escolhida === '') return;

                label.textContent = 'Quantidade (' + escolhida + ')';
                quantidade.step = decimais.includes(escolhida) ? '0.001' : '1';
            }

            unidade.addEventListener('change', function () {
                // Ao trocar de unidade, o valor anterior deixa de fazer sentido.
                quantidade.value = '';
                actualizarQuantidade();
            });

            // Mantém o campo visível quando a validação falha e a página volta.
            actualizarQuantidade();
        })();
    </script>
    {{--
        Este script gera um código EAN-13 interno no formulário de produto.
        O corpo do código começa com o prefixo 20 e recebe dez números aleatórios,
        formando os primeiros doze dígitos. O último dígito é calculado com peso
        alternado de 1 e 3. Ao preencher o campo, o evento input permite que
        validações ou scripts adicionais reconheçam imediatamente o novo valor.
    --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const barcodeInput = document.getElementById('barcode');
            const generateButton = document.getElementById('generate-barcode');

            if (!barcodeInput || !generateButton) {
                return;
            }

            generateButton.addEventListener('click', function () {
                // O prefixo 20 identifica um código interno da loja. Os dez dígitos
                // seguintes tornam o código suficientemente único para o cadastro.
                const barcodeBody = '20' + Math.floor(Math.random() * 10000000000)
                    .toString()
                    .padStart(10, '0');
                // A soma usa peso 1 nos índices pares e peso 3 nos índices ímpares.
                // Este é o cálculo utilizado pelo padrão EAN-13 para obter o dígito final.
                const weightedSum = Array.from(barcodeBody).reduce(function (sum, digit, index) {
                    return sum + Number(digit) * (index % 2 === 0 ? 1 : 3);
                }, 0);
                const checkDigit = (10 - (weightedSum % 10)) % 10;

                barcodeInput.value = barcodeBody + checkDigit;
                barcodeInput.dispatchEvent(new Event('input', { bubbles: true }));
            });
        });
    </script>
    @if (request()->routeIs('sales.create', 'sales.edit'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const products = {{ Illuminate\Support\Js::from($products->map(fn ($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'barcode' => $product->barcode,
                'code' => $product->code,
                'price' => (float) $product->sellingPrice,
                'stock' => (int) $product->quantity + ($sale?->items->firstWhere('product_id', $product->id)?->quantity ?? 0),
            ])->values()) }};
            const initialItems = {{ Illuminate\Support\Js::from(old('items', $sale?->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ])->all() ?? []) ?? []) }};
            const byId = new Map(products.map((product) => [String(product.id), product]));
            const quantities = new Map();
            const tableBody = document.getElementById('sale-items');
            const scanner = document.getElementById('barcode-scanner');
            const picker = document.getElementById('product-picker');
            const feedback = document.getElementById('sale-feedback');
            const paidInput = document.getElementById('paid');
            const changeInput = document.getElementById('change');
            const clientType = document.getElementById('client_type');
            const clientField = document.getElementById('registered-client-field');
            const clientSelect = document.getElementById('client_id');
            let totalAmount = 0;
            const formatter = new Intl.NumberFormat('pt-AO', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            function formatKz(amount) {
                return formatter.format(amount) + ' Kz';
            }

            function renderItems() {
                tableBody.replaceChildren();
                let totalCents = 0;
                let itemIndex = 0;

                quantities.forEach((quantity, productId) => {
                    const product = byId.get(productId);
                    if (!product) {
                        return;
                    }

                    const lineCents = Math.round(product.price * 100) * quantity;
                    totalCents += lineCents;
                    const row = document.createElement('tr');
                    const values = [
                        product.name,
                        product.barcode || product.code,
                        formatKz(product.price),
                    ];

                    values.forEach((value) => {
                        const cell = document.createElement('td');
                        cell.textContent = value;
                        row.appendChild(cell);
                    });

                    const quantityCell = document.createElement('td');
                    const quantityInput = document.createElement('input');
                    quantityInput.type = 'number';
                    quantityInput.min = '1';
                    quantityInput.max = String(product.stock);
                    quantityInput.value = String(quantity);
                    quantityInput.name = `items[${itemIndex}][quantity]`;
                    quantityInput.className = 'form-control';
                    quantityInput.required = true;
                    quantityInput.addEventListener('change', function () {
                        const nextQuantity = Number(quantityInput.value);
                        if (!Number.isInteger(nextQuantity) || nextQuantity < 1 || nextQuantity > product.stock) {
                            feedback.textContent = `Stock disponível para ${product.name}: ${product.stock}.`;
                            quantityInput.value = String(quantity);
                            return;
                        }
                        quantities.set(productId, nextQuantity);
                        feedback.textContent = '';
                        renderItems();
                    });
                    quantityCell.appendChild(quantityInput);
                    row.appendChild(quantityCell);

                    const subtotalCell = document.createElement('td');
                    subtotalCell.textContent = formatKz(lineCents / 100);
                    row.appendChild(subtotalCell);

                    const actionCell = document.createElement('td');
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'btn btn-sm btn-outline-danger';
                    removeButton.textContent = 'Remover';
                    removeButton.addEventListener('click', function () {
                        quantities.delete(productId);
                        renderItems();
                    });
                    actionCell.appendChild(removeButton);
                    row.appendChild(actionCell);

                    const idCell = document.createElement('td');
                    idCell.hidden = true;
                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = `items[${itemIndex}][product_id]`;
                    idInput.value = productId;
                    idCell.appendChild(idInput);
                    row.appendChild(idCell);

                    tableBody.appendChild(row);
                    itemIndex++;
                });

                const total = totalCents / 100;
                totalAmount = total;
                document.getElementById('sale-total').textContent = formatKz(total);
                const paid = Number(paidInput.value) || 0;
                changeInput.value = formatter.format(paid >= total ? paid - total : 0);
            }

            function addProduct(productId) {
                const product = byId.get(String(productId));
                if (!product || product.stock < 1) {
                    feedback.textContent = 'Seleccione um produto com stock disponível.';
                    return;
                }

                const nextQuantity = (quantities.get(String(productId)) || 0) + 1;
                if (nextQuantity > product.stock) {
                    feedback.textContent = `Stock disponível para ${product.name}: ${product.stock}.`;
                    return;
                }

                quantities.set(String(productId), nextQuantity);
                feedback.textContent = '';
                renderItems();
            }

            initialItems.forEach((item) => {
                const productId = String(item.product_id ?? item.productId ?? '');
                const quantity = Number(item.quantity ?? 1);
                const product = byId.get(productId);
                if (product) {
                    product.stock = Math.max(product.stock, quantity);
                    quantities.set(productId, quantity);
                }
            });

            document.getElementById('add-product').addEventListener('click', function () {
                addProduct(picker.value);
                picker.value = '';
            });
            scanner.addEventListener('keydown', function (event) {
                if (event.key !== 'Enter') {
                    return;
                }
                event.preventDefault();
                const scannedCode = scanner.value.trim();
                const product = products.find((item) => item.barcode === scannedCode || item.code === scannedCode);
                if (!product) {
                    feedback.textContent = 'Código de barras ou código interno não encontrado.';
                } else {
                    addProduct(product.id);
                    scanner.value = '';
                }
            });
            paidInput.addEventListener('input', function () {
                paidInput.setCustomValidity('');
                renderItems();
            });
            document.getElementById('pay-exact').addEventListener('click', function () {
                paidInput.value = totalAmount.toFixed(2);
                paidInput.setCustomValidity('');
                renderItems();
            });
            document.getElementById('sale-form').addEventListener('submit', function (event) {
                if (quantities.size === 0) {
                    event.preventDefault();
                    feedback.textContent = 'Adicione pelo menos um produto à venda.';
                    return;
                }
                if ((Number(paidInput.value) || 0) < totalAmount) {
                    event.preventDefault();
                    paidInput.setCustomValidity('O valor recebido é inferior ao total da venda.');
                    paidInput.reportValidity();
                    return;
                }
                paidInput.setCustomValidity('');
            });
            clientType.addEventListener('change', function () {
                const isRegistered = clientType.value === 'registered';
                clientField.hidden = !isRegistered;
                clientSelect.required = isRegistered;
            });
            clientType.dispatchEvent(new Event('change'));
            renderItems();
        });
    </script>
    @endif
</body>



<!-- Mirrored from https://dreamspos.dreamstechnologies.com/retail-pos/html/index.html by HTTrack Website Copier/3.x [XR&CO], Tue, 24 Nov 2026 19:54:12 GMT -->

</html>

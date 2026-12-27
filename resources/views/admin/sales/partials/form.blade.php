@php
    $initialItems = old('items', array_map(
        static fn ($item) => ['productId' => $item->product_id, 'quantity' => $item->quantity],
        $sale?->items->all() ?? [],
    ));
    $initialItems = array_map(static fn ($item) => [
        'productId' => $item['product_id'] ?? $item['productId'] ?? '',
        'quantity' => $item['quantity'] ?? 1,
    ], $initialItems);
@endphp

<form id="sale-form" action="{{ $sale ? route('sales.update', $sale) : route('sales.store') }}" method="POST">
    @csrf
    @if ($sale)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="sale_date" class="form-label">Data da venda</label>
                    <input id="sale_date" name="sale_date" type="date" class="form-control"
                        value="{{ old('sale_date', $sale?->saleDate?->format('Y-m-d') ?? now()->toDateString()) }}"
                        required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="client_type" class="form-label">Tipo de cliente</label>
                    <select id="client_type" name="client_type" class="form-select">
                        <option value="final" @selected(old('client_type', $sale?->client_id ? 'registered' : 'final') === 'final')>
                            Consumidor final
                        </option>
                        <option value="registered" @selected(old('client_type', $sale?->client_id ? 'registered' : 'final') === 'registered')>
                            Cliente registado
                        </option>
                    </select>
                </div>
                <div class="col-md-4 mb-3" id="registered-client-field">
                    <label for="client_id" class="form-label">Cliente</label>
                    <select id="client_id" name="client_id" class="form-select">
                        <option value="">Seleccione um cliente</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}"
                                @selected((string) old('client_id', $sale?->client_id ?? '') === (string) $client->id)>
                                {{ $client->name }} · {{ $client->phone }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row align-items-end g-3">
                <div class="col-md-7 mb-3">
                    <label for="barcode-scanner" class="form-label">Ler código de barras</label>
                    <input id="barcode-scanner" type="text" class="form-control"
                        placeholder="Leia o código de barras e prima Enter" autocomplete="off">
                    <small class="text-muted">Também aceita o código interno do produto.</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="product-picker" class="form-label">Ou seleccionar produto</label>
                    <select id="product-picker" class="form-select">
                        <option value="">Seleccione um produto</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @disabled($product->quantity <= 0)>
                                {{ $product->name }} · {{ $product->barcode ?: $product->code }}
                                · Stock: {{ $product->quantity }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 mb-3">
                    <button id="add-product" type="button" class="btn btn-primary w-100" aria-label="Adicionar produto">+</button>
                </div>
            </div>
            <div id="sale-feedback" class="text-danger mb-3" role="status" aria-live="polite"></div>

            <div class="table-responsive mb-4">
                <table class="table">
                    <thead class="thead-light">
                        <tr>
                            <th>Produto</th>
                            <th>Código de barras</th>
                            <th>Preço unitário</th>
                            <th>Quantidade</th>
                            <th>Subtotal</th>
                            <th>Acção</th>
                        </tr>
                    </thead>
                    <tbody id="sale-items"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total da venda</th>
                            <th id="sale-total" class="text-end">0,00 Kz</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="paid" class="form-label">Valor recebido (Kz)</label>
                    <input id="paid" name="amount_paid" type="number" class="form-control" step="0.01"
                        min="0" value="{{ old('amount_paid', $sale?->amountPaid) }}" required>
                </div>
                <div class="col-md-4 mb-3 d-flex align-items-end">
                    <button id="pay-exact" type="button" class="btn btn-outline-primary mb-3">
                        Receber valor exacto
                    </button>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="change" class="form-label">Troco (Kz)</label>
                    <input id="change" type="text" class="form-control fw-bold" value="0,00" readonly>
                </div>
            </div>

            <div class="mb-3">
                <label for="notes" class="form-label">Observações</label>
                <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="1000">{{ old('notes', $sale?->notes) }}</textarea>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('sales.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">{{ $sale ? 'Guardar alterações' : 'Registar venda' }}</button>
        </div>
    </div>
</form>

@push('scripts')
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
            const initialItems = {{ Illuminate\Support\Js::from($initialItems) }};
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
                const product = byId.get(String(item.productId));
                if (product) {
                    product.stock = Math.max(product.stock, Number(item.quantity));
                    quantities.set(String(item.productId), Number(item.quantity));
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
@endpush

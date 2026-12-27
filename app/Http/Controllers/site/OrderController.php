<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Monta as linhas e o total a partir do carrinho guardado na sessão. */
    public function cart(Request $request): View
    {
        [$items, $total] = $this->cartData($request);

        return view('site.cart.index', compact('items', 'total'));
    }

    /**
     * Acrescenta um produto ao carrinho sem ultrapassar o stock disponível.
     * A quantidade nova considera também unidades desse produto já na sessão.
     */
    public function add(Request $request, Product $product): RedirectResponse
    {
        if ($product->quantity < 1) {
            throw ValidationException::withMessages([
                'cart' => 'Este produto está sem stock disponível.',
            ]);
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.$product->quantity],
        ]);

        $cart = $request->session()->get('cart', []);
        $quantity = (int) ($validated['quantity'] ?? 1);
        $newQuantity = (int) ($cart[$product->id] ?? 0) + $quantity;

        if ($newQuantity > $product->quantity) {
            throw ValidationException::withMessages([
                'cart' => "Stock disponível para {$product->name}: {$product->quantity}.",
            ]);
        }

        $cart[$product->id] = $newQuantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produto adicionado ao carrinho.');
    }

    /** Substitui a quantidade de uma linha depois de confirmar o stock disponível. */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$product->quantity],
        ]);
        $cart = $request->session()->get('cart', []);

        if (! array_key_exists($product->id, $cart)) {
            abort(404);
        }

        $cart[$product->id] = (int) $validated['quantity'];
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Carrinho actualizado.');
    }

    /** Retira um produto do carrinho e guarda o carrinho actualizado na sessão. */
    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produto removido do carrinho.');
    }

    /**
     * Valida o checkout, confirma novamente os preços e o stock na base,
     * cria a encomenda e reserva as quantidades numa única transacção.
     * O total nunca é aceite do navegador: é calculado com os preços actuais.
     */
    public function place(Request $request): RedirectResponse
    {
        // Os dados de entrega e pagamento são validados antes de alterar carrinho ou stock.
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'min:9', 'max:30'],
            'delivery_type' => ['required', 'in:delivery,pickup'],
            'address' => ['nullable', 'required_if:delivery_type,delivery', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cash,online'],
        ]);

        // Pagamento online só é aceito quando está ativado e tem um provedor configurado.
        $onlinePayment = $validated['payment_method'] === 'online';
        if ($onlinePayment && (! config('payment.online_enabled') || blank(config('payment.provider')))) {
            throw ValidationException::withMessages([
                'payment_method' => 'O pagamento online ainda não está configurado. Escolha pagamento na entrega.',
            ]);
        }

        $cart = $request->session()->get('cart', []);

        // O processo para quando o carrinho não contém produtos.
        if ($cart === []) {
            throw ValidationException::withMessages([
                'cart' => 'Adicione produtos ao carrinho antes de enviar a encomenda.',
            ]);
        }

        // A transacção impede que a encomenda fique gravada sem as suas linhas
        // ou sem a correspondente redução de stock.
        $order = DB::transaction(function () use ($cart, $validated, $onlinePayment): Order {
            $productIds = collect(array_keys($cart))
                ->map(static fn ($id): int => (int) $id)
                ->sort()
                ->values();

            // O bloqueio serializa encomendas concorrentes e protege o último stock.
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'cart' => 'Um ou mais produtos do carrinho já não estão disponíveis.',
                ]);
            }

            $items = [];
            $totalCents = 0;

            foreach ($cart as $productId => $quantity) {
                $product = $products->get((int) $productId);
                $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

                if ($quantity === false || $quantity < 1 || $product->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stock insuficiente para {$product->name}. Actualize o carrinho.",
                    ]);
                }

                // Preços em cêntimos inteiros evitam erros de arredondamento
                // ao multiplicar o valor unitário pela quantidade.
                $unitCents = (int) round((float) $product->sellingPrice * 100);
                $lineCents = $unitCents * $quantity;
                $items[] = [
                    'product_id' => $product->id,
                    'productName' => $product->name,
                    'quantity' => $quantity,
                    'unitPrice' => number_format($unitCents / 100, 2, '.', ''),
                    'lineTotal' => number_format($lineCents / 100, 2, '.', ''),
                ];
                $totalCents += $lineCents;
            }

            do {
                $reference = 'ENC-'.Str::upper(Str::random(8));
            } while (Order::query()->where('reference', $reference)->exists());

            // A referência é gerada no servidor e verificada antes de criar a encomenda.
            // As linhas guardam uma cópia do nome e do preço para preservar o histórico.
            $order = Order::create([
                'reference' => $reference,
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'delivery_type' => $validated['delivery_type'],
                'address' => $validated['delivery_type'] === 'delivery' ? $validated['address'] : null,
                'notes' => $validated['notes'] ?? null,
                'total' => number_format($totalCents / 100, 2, '.', ''),
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'payment_provider' => $onlinePayment ? config('payment.provider') : null,
            ]);
            $order->items()->createMany($items);

            foreach ($items as $item) {
                $products->get($item['product_id'])->decrement('quantity', $item['quantity']);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.confirmation', $order->reference);
    }

    /** Mostra a confirmação e as linhas da encomenda identificada pela referência. */
    public function confirmation(string $reference): View
    {
        $order = Order::query()
            ->with('items')
            ->where('reference', $reference)
            ->firstOrFail();

        return view('site.order-confirmation.index', compact('order'));
    }

    /**
     * Reconstrói o carrinho a partir dos produtos actuais.
     * Linhas inválidas ou produtos removidos são descartados da sessão; os
     * subtotais e o total são recalculados com os preços actuais do catálogo.
     *
     * @return array{0: array<int, array{product: Product, quantity: int, lineTotal: string}>, 1: string}
     */
    private function cartData(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        $productIds = array_map('intval', array_keys($cart));
        $products = Product::query()
            ->whereIn('id', $productIds)
            ->orderBy('name')
            ->get()
            ->keyBy('id');
        $items = [];
        $totalCents = 0;
        $validCart = [];

        foreach ($cart as $productId => $quantity) {
            $product = $products->get((int) $productId);
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

            if (! $product || $quantity === false || $quantity < 1) {
                continue;
            }

            $validCart[$product->id] = $quantity;
            $lineCents = (int) round((float) $product->sellingPrice * 100) * $quantity;
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'lineTotal' => number_format($lineCents / 100, 2, '.', ''),
            ];
            $totalCents += $lineCents;
        }

        if (count($validCart) !== count($cart)) {
            $request->session()->put('cart', $validCart);
            $request->session()->flash('cart_warning', 'Produtos removidos do carrinho por já não estarem disponíveis.');
        }

        return [$items, number_format($totalCents / 100, 2, '.', '')];
    }
}

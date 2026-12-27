<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Lista as encomendas mais recentes para acompanhamento administrativo. */
    public function index(): View
    {
        $orders = Order::query()
            ->latest()
            ->paginate(15);

        return view('admin.orders.list.index', compact('orders'));
    }

    /** Mostra os dados da encomenda e as linhas de produtos que a compõem. */
    public function show(Order $order): View
    {
        $order->load('items');

        return view('admin.orders.details.index', compact('order'));
    }

    /**
     * Confirma ou cancela uma encomenda dentro de uma transacção.
     * No cancelamento, o stock reservado é reposto antes da alteração do estado.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,cancelled'],
        ]);

        DB::transaction(function () use ($order, $validated): void {
            // O bloqueio evita que duas operações administrativas alterem a mesma encomenda ao mesmo tempo.
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->with('items')
                ->findOrFail($order->id);

            if ($lockedOrder->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'status' => 'Uma encomenda cancelada não pode voltar a ser processada.',
                ]);
            }

            if ($validated['status'] === 'cancelled') {
                // Produtos removidos continuam a ter o stock reposto na linha histórica.
                foreach ($lockedOrder->items as $item) {
                    if ($item->product_id) {
                        Product::withTrashed()
                            ->whereKey($item->product_id)
                            ->increment('quantity', $item->quantity);
                    }
                }
            }

            $lockedOrder->update(['status' => $validated['status']]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', $validated['status'] === 'confirmed'
                ? 'Encomenda confirmada.'
                : 'Encomenda cancelada e stock reposto.');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representa uma encomenda da loja online, incluindo estado e pagamento.
 * Os textos constantes são apresentados no site e no painel administrativo.
 */
class Order extends Model
{
    /** Estados possíveis da encomenda e respectivos rótulos da interface. */
    public const STATUSES = [
        'pending' => 'Pendente',
        'confirmed' => 'Confirmada',
        'cancelled' => 'Cancelada',
    ];

    /** Métodos de pagamento reconhecidos pelo checkout. */
    public const PAYMENT_METHODS = [
        'cash' => 'Pagamento na entrega',
        'online' => 'Pagamento online',
    ];

    /** Estados guardados enquanto o pagamento é processado ou confirmado. */
    public const PAYMENT_STATUSES = [
        'pending' => 'Pendente',
        'paid' => 'Pago',
        'failed' => 'Falhou',
        'refunded' => 'Reembolsado',
    ];

    protected $fillable = [
        'reference',
        'customer_name',
        'phone',
        'delivery_type',
        'address',
        'notes',
        'status',
        'total',
        'payment_method',
        'payment_status',
        'payment_provider',
        'payment_reference',
        'payment_paid_at',
    ];

    /**
     * Mantém os valores monetários com duas casas e converte a data de pagamento.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'payment_paid_at' => 'datetime',
        ];
    }

    /**
     * Linhas que compõem a encomenda.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}

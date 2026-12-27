<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // Estes textos são usados em várias partes da encomenda.
    public const STATUSES = [
        'pending' => 'Pendente',
        'confirmed' => 'Confirmada',
        'cancelled' => 'Cancelada',
    ];

    public const PAYMENT_METHODS = [
        'cash' => 'Pagamento na entrega',
        'online' => 'Pagamento online',
    ];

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

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'payment_paid_at' => 'datetime',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}

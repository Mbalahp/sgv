<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Guarda uma linha da encomenda com preço e descrição fixados no momento
 * da compra, mesmo que o produto seja alterado ou removido posteriormente.
 */
class OrderItem extends Model
{
    protected $fillable = [
        'product_id',
        'productName',
        'quantity',
        'unitPrice',
        'lineTotal',
    ];

    /**
     * Converte os preços da linha para valores decimais com duas casas.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unitPrice' => 'decimal:2',
            'lineTotal' => 'decimal:2',
        ];
    }

    /** Encomenda à qual esta linha pertence. */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Produto actual, quando ainda existe na base de dados. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

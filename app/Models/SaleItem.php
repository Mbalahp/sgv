<?php

// Model responsável pelos itens de uma venda.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    // Define quais campos podem ser atribuídos em massa.
    protected $fillable = [
        'product_id',
        'productName',
        'quantity',
        'unitPrice',
        'lineTotal',
    ];

    // Mantém os preços com duas casas decimais.
    protected function casts(): array
    {
        // Mantém preços com duas casas decimais.
        return [
            'unitPrice' => 'decimal:2',
            'lineTotal' => 'decimal:2',
        ];
    }

    // O item pertence à venda que o contém.
    public function sale(): BelongsTo
    {
        // O item pertence à venda que o contém.
        return $this->belongsTo(Sale::class);
    }

    // O item referencia o produto vendido.
    public function product(): BelongsTo
    {
        // O item referencia o produto vendido.
        return $this->belongsTo(Product::class);
    }
}

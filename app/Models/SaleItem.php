<?php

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

    protected function casts(): array
    {
        // Mantém preços com duas casas decimais.
        return [
            'unitPrice' => 'decimal:2',
            'lineTotal' => 'decimal:2',
        ];
    }

    public function sale(): BelongsTo
    {
        // O item pertence à venda que o contém.
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        // O item referencia o produto vendido.
        return $this->belongsTo(Product::class);
    }
}

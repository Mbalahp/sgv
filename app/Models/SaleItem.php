<?php

// Model responsável pelos itens de uma venda.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Representa um produto vendido, preservando nome e preços praticados
 * para que o histórico não dependa dos dados actuais do produto.
 */
class SaleItem extends Model
{
    // Limita os atributos aceites ao conteúdo de uma linha de venda.
    protected $fillable = [
        'product_id',
        'productName',
        'quantity',
        'unitPrice',
        'lineTotal',
    ];

    // Os dois valores monetários são mantidos com duas casas decimais.
    /**
     * Mantém o preço unitário e o subtotal com duas casas decimais.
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

    /** Venda que contém esta linha. */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /** Produto associado, quando ainda existe. */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

<?php

// Model responsável pelos produtos e pelo stock.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    // Permite atribuição em massa somente aos campos do formulário de produto.
    protected $fillable = [
        'name',
        'supplier_id',
        'categories_id',
        'subcategory_id',
        'sellingPrice',
        'purchasePrice',
        'quantity',
        'expirationDate',
        'brand',
        'manufacturingDate',
    ];

    // Cada produto pertence a um fornecedor.
    public function supplier(): BelongsTo
    {
        // Cada produto pertence a um fornecedor.
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    // Cada produto pertence a uma categoria.
    public function category(): BelongsTo
    {
        // Cada produto pertence a uma categoria.
        return $this->belongsTo(Category::class, 'categories_id');
    }

    // Cada produto pertence a uma subcategoria.
    public function subcategory(): BelongsTo
    {
        // Cada produto pertence a uma subcategoria.
        return $this->belongsTo(Subcategory::class);
    }
}

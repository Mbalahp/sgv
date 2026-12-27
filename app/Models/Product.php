<?php

// Model responsável pelos produtos e pelo stock.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    // Unidades disponíveis: valor guardado => texto mostrado.
    public const UNIDADES = [
        'un' => 'Unidade',
        'kg' => 'Quilograma (kg)',
        'g' => 'Grama (g)',
        'l' => 'Litro (L)',
        'ml' => 'Mililitro (ml)',
        'm' => 'Metro (m)',
        'cx' => 'Caixa',
        'pct' => 'Pacote',
    ];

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
        'unit',
        'code',
        'barcode',
        'imagePath',
        'manufacturingDate',
    ];

    // Evita que a quantidade apareça como "5.000".
    protected $casts = [
        'quantity' => 'float',
    ];

    // Cada produto pertence a um fornecedor.
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    // Cada produto pertence a uma categoria.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categories_id');
    }

    // Cada produto pertence a uma subcategoria.
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($produto) {
            // Garante que o código gerado é 100% único no banco
            do {
                $code = 'PRD-'.strtoupper(Str::random(6));
            } while (self::where('code', $code)->exists());

            $produto->code = $code;
        });
    }

    public function getRouteKeyName()
    {
        return 'code';
    }
}

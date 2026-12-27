<?php

// Model responsável pelas subcategorias dos produtos.

namespace App\Models;

use Database\Factories\SubcategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Classifica produtos dentro de uma categoria principal.
 * Soft delete oculta a subcategoria sem apagar a sua referência histórica.
 */
class Subcategory extends Model
{
    /** @use HasFactory<SubcategoryFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'description',
    ];

    /** Categoria principal desta subcategoria. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Produtos classificados nesta subcategoria. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}

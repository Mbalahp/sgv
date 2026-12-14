<?php

// Model responsável pelas subcategorias dos produtos.

namespace App\Models;

use Database\Factories\SubcategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    // A subcategoria pertence a uma categoria.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Uma subcategoria pode possuir vários produtos.
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}

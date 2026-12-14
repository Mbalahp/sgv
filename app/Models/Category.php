<?php

// Model responsável pelas categorias dos produtos.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
    ];

    // Uma categoria pode possuir vários produtos.
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'categories_id');
    }

    // Uma categoria pode possuir várias subcategorias.
    public function subcategories(): HasMany
    {
        return $this->hasMany(Subcategory::class);
    }
}

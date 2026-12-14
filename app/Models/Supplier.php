<?php

// Model responsável pelos fornecedores.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;

    // Permite atribuição em massa somente aos campos do fornecedor.
    protected $fillable = [
        'name',
        'productType',
        'email',
        'phone',
        'nif',
        'address',
    ];

    // Um fornecedor pode fornecer vários produtos.
    public function products(): HasMany
    {
        // Um fornecedor pode fornecer vários produtos.
        return $this->hasMany(Product::class, 'supplier_id');
    }
}

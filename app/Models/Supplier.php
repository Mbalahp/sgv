<?php

// Model responsável pelos fornecedores.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Guarda contactos, identificação e estado de aprovação de um fornecedor.
 * Soft delete preserva referências do fornecedor em produtos e relatórios.
 */
class Supplier extends Model
{
    use SoftDeletes;

    // Apenas os dados editáveis do fornecedor podem ser atribuídos em massa.
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'nif',
        'status',
        'code',
    ];

    /** Produtos associados a este fornecedor. */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'supplier_id');
    }
}

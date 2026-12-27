<?php

// Model responsável pelos dados dos clientes.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Guarda os dados de clientes usados nas vendas administrativas.
 * O soft delete permite ocultar clientes sem apagar o histórico de vendas.
 */
class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'nif',
    ];
}

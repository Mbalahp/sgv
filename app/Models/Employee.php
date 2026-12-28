<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Registo operacional do funcionário, separado da conta usada para autenticação.
 *
 * A ligação com User identifica quem pode iniciar sessão; o código é gerado
 * quando o registo é criado e permanece disponível para identificar vendas antigas.
 */
class Employee extends Model
{
    // "adress" mantém o nome da coluna já existente na migration original.
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'adress',
        'gender',
        'email',
        'code',
    ];

    /**
     * Conta que o funcionário usa para entrar no painel.
     *
     * A relação é opcional para permitir a leitura de registos antigos criados
     * antes de cada funcionário ter uma conta própria.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vendas associadas ao funcionário.
     *
     * O código guardado em cada venda funciona como cópia histórica caso a
     * relação com este registo venha a ser removida.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}

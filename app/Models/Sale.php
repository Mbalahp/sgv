<?php

// Model responsável pelas vendas.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Cabeçalho de uma venda presencial: cliente opcional, data, totais e pagamento.
 * Os produtos vendidos ficam nas linhas relacionadas em SaleItem.
 */
class Sale extends Model
{
    // Campos permitidos para gravar a venda; employee_code é um snapshot do
    // código no momento do registo, além da relação employee_id.
    protected $fillable = [
        'client_id',
        'employee_id',
        'employee_code',
        'saleDate',
        'total',
        'amountPaid',
        'changeAmount',
        'notes',
    ];

    // Mantém a data como data e o total com precisão decimal para apresentação.
    /**
     * Converte a data da venda e preserva o total como decimal monetário.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'saleDate' => 'date',
            'total' => 'decimal:2',
        ];
    }

    /** Cliente registado; null representa um consumidor final. */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** Funcionário autenticado que registou a venda. */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /** Linhas de produtos e quantidades que formam esta venda. */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}

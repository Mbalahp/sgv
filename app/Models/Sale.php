<?php

// Model responsável pelas vendas.

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    // Define quais campos podem ser atribuídos em massa.
    protected $fillable = [
        'client_id',
        'saleDate',
        'total',
        'amountPaid',
        'changeAmount',
        'notes',
    ];

    // Converte a data e os valores monetários.
    protected function casts(): array
    {
        // Converte a data e o total para tipos adequados ao uso.
        return [
            'saleDate' => 'date',
            'total' => 'decimal:2',
        ];
    }

    // Uma venda pode pertencer a um cliente.
    public function client(): BelongsTo
    {
        // Uma venda pode pertencer a um cliente.
        return $this->belongsTo(Client::class);
    }

    // Uma venda pode conter vários itens.
    public function items(): HasMany
    {
        // Uma venda pode conter vários itens.
        return $this->hasMany(SaleItem::class);
    }

    // Uma venda pode receber vários pagamentos.
    public function payments(): HasMany
    {
        // Uma venda pode receber vários pagamentos.
        return $this->hasMany(Payment::class);
    }
}

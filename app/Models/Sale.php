<?php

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
        'notes',
    ];

    protected function casts(): array
    {
        // Converte a data e o total para tipos adequados ao uso.
        return [
            'saleDate' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        // Uma venda pode pertencer a um cliente.
        return $this->belongsTo(Client::class);
    }

    public function items(): HasMany
    {
        // Uma venda pode conter vários itens.
        return $this->hasMany(SaleItem::class);
    }

    public function payments(): HasMany
    {
        // Uma venda pode receber vários pagamentos.
        return $this->hasMany(Payment::class);
    }
}

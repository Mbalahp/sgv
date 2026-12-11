<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    // Define quais campos podem ser atribuídos em massa.
    protected $fillable = [
        'sale_id',
        'amount',
        'method',
        'paidAt',
        'notes',
    ];

    protected function casts(): array
    {
        // Mantém o valor com duas casas e converte a data do pagamento.
        return [
            'amount' => 'decimal:2',
            'paidAt' => 'datetime',
        ];
    }

    public function sale(): BelongsTo
    {
        // O pagamento pertence à venda que foi paga.
        return $this->belongsTo(Sale::class);
    }
}

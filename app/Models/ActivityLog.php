<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Entrada persistida no histórico de auditoria.
 *
 * A ação e a descrição são snapshots textuais; subject identifica opcionalmente
 * qualquer modelo relacionado através de uma relação polimórfica.
 */
class ActivityLog extends Model
{
    // Estes atributos são preenchidos pelo ActivityLogger, não por formulários públicos.
    protected $fillable = [
        'user_id',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'properties',
        'ip_address',
        'user_agent',
    ];

    /**
     * Converte o JSON de propriedades adicionais em array PHP.
     *
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    /** Utilizador que praticou a ação; pode ser null se a conta for removida. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Modelo opcional afetado pela atividade, como uma venda, perfil ou funcionário. */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}

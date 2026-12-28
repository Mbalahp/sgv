<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Centraliza a criação dos registos de auditoria da aplicação.
 *
 * Os controladores e os eventos de autenticação usam este serviço para manter
 * o mesmo formato de ator, ação, assunto e contexto da requisição.
 */
class ActivityLogger
{
    /**
     * @param  array<string, mixed>  $properties
     */
    public function record(
        ?User $actor,
        string $action,
        string $description,
        ?Model $subject = null,
        array $properties = [],
    ): ActivityLog {
        // A requisição fornece dados úteis para rastrear a origem da atividade.
        $request = request();

        return ActivityLog::create([
            'user_id' => $actor?->id,
            'action' => $action,
            'description' => $description,
            // Guarda o tipo e a chave do modelo sem exigir uma FK por cada módulo.
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            // Evita guardar um objeto JSON vazio quando não há dados adicionais.
            'properties' => $properties ?: null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}

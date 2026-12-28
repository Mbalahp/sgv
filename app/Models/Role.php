<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Perfil configurável que agrupa as permissões atribuídas às contas de utilizador.
 *
 * O perfil de sistema Administrador é especial: não depende da lista JSON de
 * permissões e, por isso, conserva acesso integral mesmo quando o catálogo muda.
 */
class Role extends Model
{
    // is_system é controlado pela aplicação e não pode ser definido pelo formulário.
    protected $fillable = [
        'name',
        'description',
        'permissions',
        'login_route',
    ];

    /**
     * Converte a lista JSON em array e o indicador de perfil de sistema em boolean.
     *
     * @return array<string, mixed>
     */
    protected function casts(): array
    {
        return [
            'permissions' => 'array',
            'is_system' => 'boolean',
        ];
    }

    /** Contas que utilizam este perfil de acesso. */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Decide se este perfil autoriza uma chave de permissão.
     *
     * Perfis normais exigem a chave na lista configurada; o perfil de sistema
     * concede acesso integral sem precisar duplicar todas as chaves no banco.
     */
    public function allows(string $permission): bool
    {
        return $this->is_system || in_array($permission, $this->permissions ?? [], true);
    }
}

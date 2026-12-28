<?php

// Model responsável pelos usuários autenticados.

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Utilizador autenticável do painel.
 * Os atributos sensíveis ficam ocultos nas serializações e a password é
 * convertida para hash pelo cast antes de ser guardada.
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Perfil que fornece as permissões de acesso à conta. */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /** Registo de funcionário correspondente a esta conta, se já estiver associado. */
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    /**
     * Verifica a permissão após confirmar que a conta está ativa e tem um perfil.
     *
     * loadMissing evita repetir a consulta ao perfil quando várias verificações
     * de navegação e autorização ocorrem durante a mesma requisição.
     */
    public function hasPermission(string $permission): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $this->loadMissing('role');

        return $this->role?->allows($permission) ?? false;
    }

    /**
     * Converte a verificação de email em data e protege a password com hash.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // O hash é criado automaticamente ao atribuir uma nova password.
            'password' => 'hashed',
            // Contas desativadas não podem autenticar nem passar pelo middleware.
            'is_active' => 'boolean',
        ];
    }
}

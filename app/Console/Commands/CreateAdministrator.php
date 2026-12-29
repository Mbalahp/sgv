<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdministrator extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Create the first administrator account';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Execute este comando num terminal interativo.');

            return self::FAILURE;
        }

        $role = Role::query()->where('is_system', true)->first();

        if (! $role) {
            $this->error('Perfil Administrador não encontrado. Execute as migrations primeiro.');

            return self::FAILURE;
        }

        if (User::query()->where('role_id', $role->id)->where('is_active', true)->exists()) {
            $this->error('Já existe um administrador ativo.');

            return self::FAILURE;
        }

        $name = $this->ask('Nome do administrador');
        $email = $this->ask('Email do administrador');
        $password = $this->secret('Senha');
        $passwordConfirmation = $this->secret('Confirme a senha');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::default()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($email, $name, $password, $role): User {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);
            $user->role()->associate($role);
            $user->save();

            return $user;
        });

        $this->info("Administrador criado: {$user->email}");
        $this->line('Agora entre em /login. Para registar vendas, associe esta conta a um funcionário no painel.');

        return self::SUCCESS;
    }
}

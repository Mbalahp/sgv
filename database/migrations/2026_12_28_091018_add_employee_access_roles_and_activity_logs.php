<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Perfis guardam as permissões configuráveis; is_system identifica
        // o Administrador, que recebe sempre acesso integral.
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->json('permissions');
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        // A conta pode não ter perfil durante uma transição; o sistema atribui
        // o perfil inicial abaixo e impede autenticação quando is_active for false.
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
        });

        // user_id é opcional para manter compatibilidade com funcionários antigos
        // e único para garantir no máximo um funcionário por conta de acesso.
        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
        });

        // A relação identifica o funcionário atual; employee_code preserva no
        // próprio registo o código que existia no momento da venda.
        Schema::table('sales', function (Blueprint $table) {
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('employee_code')->nullable();
        });

        // O ator pode ser removido sem apagar o evento; subject é polimórfico
        // para relacionar atividades com funcionários, perfis, vendas ou outros modelos.
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 100);
            $table->text('description');
            $table->nullableMorphs('subject');
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });

        // Cria o perfil de arranque e concede-o às contas existentes para que
        // continuem a conseguir administrar o painel após a ativação do middleware.
        $administratorRoleId = DB::table('roles')->insertGetId([
            'name' => 'Administrador',
            'description' => 'Acesso integral ao sistema.',
            'permissions' => json_encode([], JSON_THROW_ON_ERROR),
            'is_system' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->whereNull('role_id')->update([
            'role_id' => $administratorRoleId,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove primeiro a tabela de auditoria e depois as relações dependentes,
        // antes de apagar o perfil referenciado pelas contas.
        Schema::dropIfExists('activity_logs');

        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropColumn(['employee_id', 'employee_code']);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id', 'is_active']);
        });

        Schema::dropIfExists('roles');
    }
};

<?php

// AUTOCOMMENT: Implementa a lógica relacionada a 2026_11_25_101915_create_suppliers_table.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            // Campos básicos usados no cadastro e na pesquisa de fornecedores.
            $table->string('name');
            $table->string('address');
            $table->string('phone');
            $table->string('nif');
            $table->string('email');
            $table->string('productType');
            $table->string('code')->unique();
            $table->string('status');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};

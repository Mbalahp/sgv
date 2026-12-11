<?php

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
        Schema::create('clients_tables', function (Blueprint $table) {
            $table->id();
            // Dados usados para identificar o cliente nas vendas.
            $table->string('name');
            $table->string('nif')->nullable();
            $table->string('phone');
            // Soft delete permite manter o histórico de vendas do cliente.
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients_tables');
    }
};

<?php

// AUTOCOMMENT: Implementa a lógica relacionada a 2026_12_09_233213_create_payments_table.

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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            // Excluir a venda remove seus pagamentos automaticamente.
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount');
            // Método permitido é validado pelo controlador.
            $table->string('method');
            $table->dateTime('paidAt');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

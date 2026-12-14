<?php

// AUTOCOMMENT: Implementa a lógica relacionada a 2026_12_09_233036_create_sale_items_table.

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
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            // Excluir a venda remove seus itens automaticamente.
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            // O nome é armazenado para manter o histórico mesmo após alterações no produto.
            $table->string('productName');
            $table->unsignedInteger('quantity');
            // Preço unitário e total são gravados em duas casas decimais.
            $table->decimal('unitPrice');
            $table->decimal('lineTotal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};

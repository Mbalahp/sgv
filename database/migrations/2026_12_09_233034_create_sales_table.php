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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            // O cliente é opcional para permitir vendas sem identificação.
            $table->foreignId('client_id')->nullable()->constrained('clients_tables')->nullOnDelete();
            $table->date('saleDate');
            // O total guarda o valor final da venda em duas casas decimais.
            $table->decimal('total');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};

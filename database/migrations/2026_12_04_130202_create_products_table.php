<?php

// AUTOCOMMENT: Implementa a lógica relacionada a 2026_12_04_130202_create_products_table.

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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()->nullable();
            $table->string('barcode')->nullable()->unique();
            $table->string('imagePath')->nullable();
            $table->string('name');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            // Categoria e subcategoria são obrigatórias e mantêm o produto organizado.
            $table->foreignId('categories_id')->constrained('categories');
            $table->foreignId('subcategory_id')->constrained('subcategories')->restrictOnDelete();
            $table->decimal('sellingPrice');
            $table->decimal('purchasePrice');
            $table->integer('quantity');
            $table->string('unit');
            $table->date('expirationDate');
            $table->date('manufacturingDate');
            $table->string('brand');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

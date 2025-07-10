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
        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom du médicament
            $table->string('generic_name')->nullable(); // Nom générique
            $table->string('dosage')->nullable(); // Dosage (ex: 500mg)
            $table->string('form')->nullable(); // Forme (comprimé, sirop, etc.)
            $table->text('description')->nullable(); // Description
            $table->decimal('price', 10, 2); // Prix unitaire
            $table->integer('stock_quantity')->default(0); // Quantité en stock
            $table->string('manufacturer')->nullable(); // Fabricant
            $table->string('category')->nullable(); // Catégorie
            $table->boolean('requires_prescription')->default(false); // Nécessite une ordonnance
            $table->boolean('is_available')->default(true); // Disponible à la vente
            $table->date('expiry_date')->nullable(); // Date d'expiration
            $table->string('barcode')->nullable(); // Code-barres
            $table->timestamps();
            $table->softDeletes();
            $table->index(['name', 'generic_name']);
            $table->index('category');
            $table->index('is_available');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medications');
    }
};

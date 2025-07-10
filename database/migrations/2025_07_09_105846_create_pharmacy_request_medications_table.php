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
        Schema::create('pharmacy_request_medications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_request_id')->constrained()->onDelete('cascade');
            $table->foreignId('medication_id')->constrained()->onDelete('cascade');
            $table->integer('quantity_requested'); // Quantité demandée
            $table->integer('quantity_approved')->nullable(); // Quantité approuvée
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('notes')->nullable(); // Notes de l'admin
            $table->foreignId('validated_by')->nullable()->constrained('users'); // Admin qui a validé
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
            $table->unique(['pharmacy_request_id', 'medication_id'], 'prm_request_medication_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_request_medications');
    }
};

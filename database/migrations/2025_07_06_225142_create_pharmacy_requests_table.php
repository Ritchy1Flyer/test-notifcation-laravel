<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pharmacy_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('request_number')->unique(); // Numéro de demande auto-généré
            $table->text('medications'); // Liste des médicaments demandés
            $table->text('medical_reason'); // Raison médicale
            $table->decimal('estimated_amount', 10, 2)->nullable(); // Montant estimé
            $table->string('doctor_name')->nullable(); // Nom du médecin prescripteur
            $table->string('prescription_file')->nullable(); // Fichier ordonnance
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_comment')->nullable(); // Commentaire de l'admin
            $table->foreignId('validated_by')->nullable()->constrained('users'); // Admin qui a validé
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pharmacy_requests');
    }
};

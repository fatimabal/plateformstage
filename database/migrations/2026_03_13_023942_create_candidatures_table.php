<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('offre_id')->constrained('offres_stage')->onDelete('cascade');
            $table->text('lettre_motivation');
            $table->string('cv_path', 191)->nullable();
            $table->enum('statut', ['en_attente', 'accepte', 'refuse', 'valide_chef'])->default('en_attente');
            $table->text('commentaire_entreprise')->nullable();
            $table->text('commentaire_chef')->nullable();
            $table->timestamps();
        });

        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidature_id')->constrained('candidatures')->onDelete('cascade');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->enum('statut', ['en_cours', 'termine', 'abandonne'])->default('en_cours');
            $table->string('maitre_stage', 191)->nullable();
            $table->string('rapport_path', 191)->nullable();
            $table->integer('note')->nullable();
            $table->text('appreciation')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('stages');
        Schema::dropIfExists('candidatures');
    }
};
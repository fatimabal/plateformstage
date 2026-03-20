<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('offres_stage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('users')->onDelete('cascade');
            $table->string('titre', 191);
            $table->text('description');
            $table->string('domaine', 191);
            $table->integer('duree_mois');
            $table->date('date_debut');
            $table->date('date_fin_candidature');
            $table->string('lieu', 191);
            $table->decimal('remuneration', 8, 2)->default(0);
            $table->enum('statut', ['en_attente', 'approuve', 'rejete', 'ferme'])->default('en_attente');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('offres_stage'); }
};
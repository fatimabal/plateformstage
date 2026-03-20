<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email', 191)->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'etudiant', 'entreprise', 'chef_departement'])->default('etudiant');
            $table->string('telephone', 191)->nullable();
            $table->string('adresse', 191)->nullable();
            $table->string('filiere', 191)->nullable();
            $table->string('niveau', 191)->nullable();
            $table->string('numero_etudiant', 191)->nullable();
            $table->string('nom_entreprise', 191)->nullable();
            $table->string('secteur_activite', 191)->nullable();
            $table->string('site_web', 191)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('users'); }
};
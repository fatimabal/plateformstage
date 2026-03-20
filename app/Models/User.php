<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'telephone', 'adresse',
        'filiere', 'niveau', 'numero_etudiant',
        'nom_entreprise', 'secteur_activite', 'site_web',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function isAdmin(): bool        { return $this->role === 'admin'; }
    public function isEtudiant(): bool     { return $this->role === 'etudiant'; }
    public function isEntreprise(): bool   { return $this->role === 'entreprise'; }
    public function isChefDept(): bool     { return $this->role === 'chef_departement'; }

    public function offresStage()  { return $this->hasMany(OffreStage::class, 'entreprise_id'); }
    public function candidatures() { return $this->hasMany(Candidature::class, 'etudiant_id'); }
}
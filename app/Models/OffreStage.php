<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OffreStage extends Model
{
    protected $table = 'offres_stage';
    protected $fillable = [
        'entreprise_id', 'titre', 'description', 'domaine',
        'duree_mois', 'date_debut', 'date_fin_candidature',
        'lieu', 'remuneration', 'statut'
    ];
    protected $casts = [
        'date_debut'           => 'date',
        'date_fin_candidature' => 'date',
    ];
    public function entreprise()   { return $this->belongsTo(User::class, 'entreprise_id'); }
    public function candidatures() { return $this->hasMany(Candidature::class, 'offre_id'); }

    public function statutLabel(): string {
        return match($this->statut) {
            'approuve' => 'Approuvé',
            'rejete'   => 'Rejeté',
            'ferme'    => 'Fermé',
            default    => 'En attente',
        };
    }
}
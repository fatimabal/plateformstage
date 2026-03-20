<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    protected $fillable = [
        'etudiant_id', 'offre_id', 'lettre_motivation',
        'cv_path', 'statut', 'commentaire_entreprise', 'commentaire_chef'
    ];
    public function etudiant() { return $this->belongsTo(User::class, 'etudiant_id'); }
    public function offre()    { return $this->belongsTo(OffreStage::class, 'offre_id'); }
    public function stage()    { return $this->hasOne(Stage::class); }

    public function statutLabel(): string {
        return match($this->statut) {
            'accepte'     => 'Accepté',
            'refuse'      => 'Refusé',
            'valide_chef' => 'Validé par chef',
            default       => 'En attente',
        };
    }
}
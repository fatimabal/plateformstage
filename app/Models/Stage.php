<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $fillable = [
        'candidature_id', 'date_debut', 'date_fin',
        'statut', 'maitre_stage', 'rapport_path', 'note', 'appreciation'
    ];
    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
    ];
    public function candidature() { return $this->belongsTo(Candidature::class); }
}
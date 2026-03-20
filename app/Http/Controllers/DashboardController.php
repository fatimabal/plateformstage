<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OffreStage;
use App\Models\Candidature;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $data = match($user->role) {
            'admin' => [
                'total_users'        => User::count(),
                'total_etudiants'    => User::where('role', 'etudiant')->count(),
                'total_entreprises'  => User::where('role', 'entreprise')->count(),
                'total_offres'       => OffreStage::count(),
                'offres_en_attente'  => OffreStage::where('statut', 'en_attente')->count(),
                'total_candidatures' => Candidature::count(),
                'derniers_users'     => User::latest()->take(5)->get(),
            ],
            'etudiant' => [
                'offres_disponibles'   => OffreStage::where('statut', 'approuve')->count(),
                'mes_candidatures'     => Candidature::where('etudiant_id', $user->id)->count(),
                'candidatures_recentes'=> Candidature::where('etudiant_id', $user->id)
                                            ->with('offre.entreprise')->latest()->take(5)->get(),
                'offres_recentes'      => OffreStage::where('statut', 'approuve')
                                            ->with('entreprise')->latest()->take(4)->get(),
            ],
            'entreprise' => [
                'mes_offres'          => OffreStage::where('entreprise_id', $user->id)->count(),
                'candidatures_recues' => Candidature::whereHas('offre', fn($q) => $q->where('entreprise_id', $user->id))->count(),
                'offres_approuvees'   => OffreStage::where('entreprise_id', $user->id)->where('statut', 'approuve')->count(),
                'mes_offres_liste'    => OffreStage::where('entreprise_id', $user->id)->latest()->take(5)->get(),
            ],
         'chef_departement' => [
    'candidatures_a_valider' => Candidature::whereIn('statut', ['accepte'])->count(), 
    'stages_en_cours'        => Candidature::where('statut', 'valide_chef')->count(),  
    'total_etudiants'        => User::where('role', 'etudiant')->count(),
    'candidatures_recentes'  => Candidature::whereIn('statut', ['accepte', 'valide_chef'])
                                ->with(['etudiant', 'offre.entreprise'])->latest()->take(5)->get(),
],
            default => []
        };

        return view('dashboard.' . $user->role, compact('user', 'data'));
    }
}

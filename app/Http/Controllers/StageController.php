<?php
namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\Http\Request;

class StageController extends Controller
{
    public function index()
    {
        $stages = Stage::with(['candidature.etudiant', 'candidature.offre.entreprise'])
                    ->latest()->paginate(10);
        return view('stages.index', compact('stages'));
    }

    public function evaluer(Request $request, Stage $stage)
    {
        $request->validate([
            'note'         => 'required|integer|min:0|max:20',
            'appreciation' => 'required|string|min:10',
            'maitre_stage' => 'nullable|string',
            'statut'       => 'required|in:en_cours,termine,abandonne',
        ]);

        $stage->update([
            'note'         => $request->note,
            'appreciation' => $request->appreciation,
            'maitre_stage' => $request->maitre_stage,
            'statut'       => $request->statut,
        ]);

        return back()->with('success', 'Évaluation enregistrée avec succès !');
    }
}
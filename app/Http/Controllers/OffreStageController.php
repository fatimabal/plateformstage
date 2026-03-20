<?php

namespace App\Http\Controllers;

use App\Models\OffreStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OffreStageController extends Controller
{
    public function index()
    {
        $offres = OffreStage::where('statut', 'approuve')
                    ->with('entreprise')
                    ->latest()
                    ->paginate(10);
        return view('offres.index', compact('offres'));
    }

    public function show(OffreStage $offre)
    {
        $offre->load('entreprise', 'candidatures');
        $dejaPostule = false;
        if (Auth::user()->isEtudiant()) {
            $dejaPostule = $offre->candidatures()
                ->where('etudiant_id', Auth::id())->exists();
        }
        return view('offres.show', compact('offre', 'dejaPostule'));
    }

    public function create()
    {
        return view('offres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'               => 'required|string|max:255',
            'description'         => 'required|string',
            'domaine'             => 'required|string',
            'duree_mois'          => 'required|integer|min:1|max:24',
            'date_debut'          => 'required|date|after:today',
            'date_fin_candidature'=> 'required|date|before:date_debut',
            'lieu'                => 'required|string',
            'remuneration'        => 'nullable|numeric|min:0',
        ]);

        OffreStage::create([
            ...$request->only([
                'titre', 'description', 'domaine', 'duree_mois',
                'date_debut', 'date_fin_candidature', 'lieu', 'remuneration'
            ]),
            'entreprise_id' => Auth::id(),
            'statut'        => 'en_attente',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Offre soumise ! Elle sera visible après approbation.');
    }

    public function edit(OffreStage $offre)
    {
        abort_if($offre->entreprise_id !== Auth::id(), 403);
        return view('offres.edit', compact('offre'));
    }

    public function update(Request $request, OffreStage $offre)
    {
        abort_if($offre->entreprise_id !== Auth::id(), 403);
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'required|string',
            'domaine'     => 'required|string',
            'duree_mois'  => 'required|integer|min:1',
            'lieu'        => 'required|string',
        ]);
        $offre->update($request->only([
            'titre', 'description', 'domaine', 'duree_mois',
            'date_debut', 'date_fin_candidature', 'lieu', 'remuneration'
        ]));
        return redirect()->route('dashboard')->with('success', 'Offre mise à jour.');
    }
}

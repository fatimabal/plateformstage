<?php
namespace App\Http\Controllers;
use App\Models\Stage; 
use App\Models\Candidature;
use App\Models\OffreStage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidatureController extends Controller
{
    // Étudiant : liste de ses candidatures
    public function indexEtudiant()
    {
        $candidatures = Candidature::where('etudiant_id', Auth::id())
                        ->with('offre.entreprise')->latest()->paginate(10);
        return view('candidatures.etudiant', compact('candidatures'));
    }

    // Entreprise : candidatures reçues
    public function indexEntreprise()
    {
        $candidatures = Candidature::whereHas('offre', fn($q) =>
                            $q->where('entreprise_id', Auth::id()))
                        ->with(['etudiant', 'offre'])->latest()->paginate(10);
        return view('candidatures.entreprise', compact('candidatures'));
    }

    // Chef département : candidatures acceptées à valider
 public function indexChef()
{
    $candidatures = Candidature::with(['etudiant', 'offre.entreprise'])
        ->whereIn('statut', ['accepte', 'valide_chef', 'refuse'])  
        ->latest()
        ->paginate(10);

    return view('candidatures.chef', compact('candidatures'));
}

    // Étudiant : formulaire postuler
    public function create(OffreStage $offre)
    {
        abort_if($offre->statut !== 'approuve', 404);
        return view('candidatures.create', compact('offre'));
    }

    // Étudiant : soumettre candidature
    public function store(Request $request, OffreStage $offre)
    {
        $request->validate([
            'lettre_motivation' => 'required|string|min:100',
        ]);

        $dejaPostule = Candidature::where('etudiant_id', Auth::id())
                        ->where('offre_id', $offre->id)->exists();
        if ($dejaPostule) {
            return back()->withErrors(['error' => 'Vous avez déjà postulé à cette offre.']);
        }

        Candidature::create([
            'etudiant_id'       => Auth::id(),
            'offre_id'          => $offre->id,
            'lettre_motivation' => $request->lettre_motivation,
        ]);

        return redirect()->route('candidatures.etudiant')
            ->with('success', 'Candidature envoyée avec succès !');
    }

    // Entreprise : accepter/refuser
    public function decisionEntreprise(Request $request, Candidature $candidature)
    {
        $request->validate([
            'decision'    => 'required|in:accepte,refuse',
            'commentaire' => 'nullable|string'
        ]);
        $candidature->update([
            'statut'                 => $request->decision,
            'commentaire_entreprise' => $request->commentaire,
        ]);
        return back()->with('success', 'Décision enregistrée.');
    }
public function validerChef(Request $request, Candidature $candidature)
{
    $request->validate(['commentaire' => 'nullable|string']);

    $decision = $request->input('decision');

    if ($decision === 'refuser') {
        $candidature->update([
            'statut'           => 'refuse',
            'commentaire_chef' => $request->commentaire,
        ]);
        return back()->with('success', 'Candidature refusée.');
    }

    // Valider
    $candidature->update([
        'statut'           => 'valide_chef',
        'commentaire_chef' => $request->commentaire,
    ]);

    // Créer le stage
    Stage::create([
        'candidature_id' => $candidature->id,
        'date_debut'     => $candidature->offre->date_debut,
        'date_fin'       => $candidature->offre->date_debut->addMonths($candidature->offre->duree_mois),
        'statut'         => 'en_cours',
        'maitre_stage'   => null,
    ]);

    return back()->with('success', 'Stage validé et enregistré !');
}
}
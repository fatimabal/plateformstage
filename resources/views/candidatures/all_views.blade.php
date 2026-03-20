{{-- resources/views/candidatures/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Postuler')
@section('page-title', '📝 Postuler à l\'offre')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
    <div class="card mb-3" style="border-left:4px solid #1a3a5c;">
        <div class="card-body p-3">
            <h6 class="fw-bold mb-0">{{ $offre->titre }}</h6>
            <p class="text-muted mb-0 small">
                {{ $offre->entreprise->nom_entreprise ?? $offre->entreprise->name }}
                · {{ $offre->lieu }} · {{ $offre->duree_mois }} mois
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Votre candidature</h6>
            <form action="{{ route('candidatures.store', $offre) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">Lettre de motivation *</label>
                    <textarea name="lettre_motivation" class="form-control" rows="10"
                              placeholder="Présentez-vous, expliquez votre intérêt pour ce stage et vos compétences pertinentes...
Minimum 100 caractères.">{{ old('lettre_motivation') }}</textarea>
                    <div class="form-text">Minimum 100 caractères</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane me-2"></i>Envoyer ma candidature
                    </button>
                    <a href="{{ route('offres.show', $offre) }}" class="btn btn-outline-secondary btn-lg">Retour</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection


     <!-- resources/views/candidatures/etudiant.blade.php -->
@extends('layouts.app')
@section('title', 'Mes Candidatures')
@section('page-title', '📋 Mes Candidatures')
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Offre</th><th>Entreprise</th><th>Domaine</th><th>Statut</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @forelse($candidatures as $c)
                    <tr>
                        <td>
                            <a href="{{ route('offres.show', $c->offre) }}" class="text-decoration-none fw-semibold">
                                {{ $c->offre->titre }}
                            </a>
                        </td>
                        <td>{{ $c->offre->entreprise->nom_entreprise ?? $c->offre->entreprise->name }}</td>
                        <td>{{ $c->offre->domaine }}</td>
                        <td>
                            <span class="badge badge-{{ $c->statut }}">{{ $c->statutLabel() }}</span>
                            @if($c->commentaire_entreprise)
                            <div class="text-muted small mt-1">{{ Str::limit($c->commentaire_entreprise, 60) }}</div>
                            @endif
                        </td>
                        <td>{{ $c->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted p-5">
                            <i class="fas fa-file-alt fa-2x mb-2"></i>
                            <p>Aucune candidature. <a href="{{ route('offres.index') }}">Trouver un stage</a></p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $candidatures->links() }}
@endsection


     <!-- resources/views/candidatures/entreprise.blade.php -->
@extends('layouts.app')
@section('title', 'Candidatures Reçues')
@section('page-title', '👥 Candidatures Reçues')
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Étudiant</th><th>Offre</th><th>Lettre</th><th>Statut</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($candidatures as $c)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $c->etudiant->name }}</div>
                            <div class="text-muted small">{{ $c->etudiant->filiere }} {{ $c->etudiant->niveau }}</div>
                        </td>
                        <td>{{ $c->offre->titre }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                    data-bs-target="#modal{{ $c->id }}">
                                <i class="fas fa-eye"></i> Lire
                            </button>
                        </td>
                        <td><span class="badge badge-{{ $c->statut }}">{{ $c->statutLabel() }}</span></td>
                        <td>
                            @if($c->statut === 'en_attente')
                            <form action="{{ route('candidatures.decision', $c) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                <input type="hidden" name="decision" id="dec{{ $c->id }}" value="accepte">
                                <textarea name="commentaire" class="form-control form-control-sm" rows="1"
                                          placeholder="Commentaire (optionnel)" style="min-width:150px;font-size:0.8rem;"></textarea>
                                <button type="submit" class="btn btn-sm btn-success"
                                        onclick="document.getElementById('dec{{ $c->id }}').value='accepte'">
                                    ✓ Accepter
                                </button>
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="document.getElementById('dec{{ $c->id }}').value='refuse'">
                                    ✗ Refuser
                                </button>
                            </form>
                            @else
                                <span class="text-muted small">Décision prise</span>
                            @endif
                        </td>
                    </tr>
                    <!-- Modal lettre motivation -->
                    <div class="modal fade" id="modal{{ $c->id }}">
                        <div class="modal-dialog"><div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title">Lettre - {{ $c->etudiant->name }}</h6>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>{{ $c->lettre_motivation }}</p>
                            </div>
                        </div></div>
                    </div>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted p-4">Aucune candidature reçue.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $candidatures->links() }}
@endsection


     <!-- resources/views/candidatures/chef.blade.php -->
@extends('layouts.app')
@section('title', 'Validations')
@section('page-title', '✅ Candidatures à Valider')
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Étudiant</th><th>Filière/Niveau</th><th>Offre</th><th>Entreprise</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($candidatures as $c)
                    <tr>
                        <td>{{ $c->etudiant->name }}</td>
                        <td>{{ $c->etudiant->filiere }} - {{ $c->etudiant->niveau }}</td>
                        <td>{{ $c->offre->titre }}</td>
                        <td>{{ $c->offre->entreprise->nom_entreprise ?? $c->offre->entreprise->name }}</td>
                        <td>
                            <form action="{{ route('candidatures.valider', $c) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="text" name="commentaire" class="form-control form-control-sm"
                                       placeholder="Commentaire..." style="max-width:200px;">
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i>Valider
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted p-5">
                        <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                        <p>Aucune candidature en attente de validation.</p>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $candidatures->links() }}
@endsection

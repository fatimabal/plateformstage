@extends('layouts.app')
@section('title', 'Validations')
@section('page-title', '✅ Suivi des Candidatures')
@section('content')

{{-- EN ATTENTE DE VALIDATION --}}
@php $aValider = $candidatures->filter(fn($c) => $c->statut === 'accepte'); @endphp

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-clock text-warning me-2"></i>En attente de validation</span>
        <span class="badge bg-warning text-dark">{{ $aValider->count() }}</span>
    </div>
    <div class="card-body p-0">
        @if($aValider->count() > 0)
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Étudiant</th>
                    <th>Filière/Niveau</th>
                    <th>Offre</th>
                    <th>Entreprise</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($aValider as $candidature)
                <tr>
                    <td class="fw-semibold">{{ $candidature->etudiant->name }}</td>
                    <td>{{ $candidature->etudiant->filiere }} - {{ $candidature->etudiant->niveau }}</td>
                    <td>{{ $candidature->offre->titre }}</td>
                    <td>{{ $candidature->offre->entreprise->nom_entreprise ?? $candidature->offre->entreprise->name }}</td>
                    <td>
                        <form action="{{ route('candidatures.valider', $candidature) }}" method="POST">
                            @csrf
                            <textarea name="commentaire" class="form-control form-control-sm mb-2"
                                      rows="1" placeholder="Commentaire (optionnel)"></textarea>
                            <div class="d-flex gap-2">
                                <button type="submit" name="decision" value="valider" class="btn btn-success btn-sm">
                                    <i class="fas fa-check me-1"></i>Valider
                                </button>
                                <button type="submit" name="decision" value="refuser" class="btn btn-danger btn-sm">
                                    <i class="fas fa-times me-1"></i>Refuser
                                </button>
                            </div>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="text-center text-muted py-4">
            <i class="fas fa-check-circle fa-2x mb-2 d-block text-success"></i>
            Aucune candidature en attente de validation.
        </div>
        @endif
    </div>
</div>

{{-- DÉJÀ VALIDÉES --}}
@php $dejaValides = $candidatures->filter(fn($c) => $c->statut === 'valide_chef'); @endphp
{{-- REFUSÉES PAR CHEF --}}
@php $refusesChef = $candidatures->filter(fn($c) => $c->statut === 'refuse'); @endphp

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-check-circle text-success me-2"></i>Déjà validés</span>
        <span class="badge bg-success">{{ $dejaValides->count() }}</span>
    </div>
    <div class="card-body p-0">
        @if($dejaValides->count() > 0)
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Étudiant</th>
                    <th>Filière/Niveau</th>
                    <th>Offre</th>
                    <th>Entreprise</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dejaValides as $candidature)
                <tr>
                    <td class="fw-semibold">{{ $candidature->etudiant->name }}</td>
                    <td>{{ $candidature->etudiant->filiere }} - {{ $candidature->etudiant->niveau }}</td>
                    <td>{{ $candidature->offre->titre }}</td>
                    <td>{{ $candidature->offre->entreprise->nom_entreprise ?? $candidature->offre->entreprise->name }}</td>
                    <td>
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i>Validé par chef
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="text-center text-muted py-4">
            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
            Aucun stage validé pour le moment.
        </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-times-circle text-danger me-2"></i>Refusés</span>
        <span class="badge bg-danger">{{ $refusesChef->count() }}</span>
    </div>
    <div class="card-body p-0">
        @if($refusesChef->count() > 0)
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Étudiant</th>
                    <th>Filière/Niveau</th>
                    <th>Offre</th>
                    <th>Entreprise</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($refusesChef as $candidature)
                <tr>
                    <td class="fw-semibold">{{ $candidature->etudiant->name }}</td>
                    <td>{{ $candidature->etudiant->filiere }} - {{ $candidature->etudiant->niveau }}</td>
                    <td>{{ $candidature->offre->titre }}</td>
                    <td>{{ $candidature->offre->entreprise->nom_entreprise ?? $candidature->offre->entreprise->name }}</td>
                    <td>
                        <span class="badge bg-danger">
                            <i class="fas fa-times-circle me-1"></i>Refusé par chef
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="text-center text-muted py-4">
            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
            Aucune candidature refusée.
        </div>
        @endif
    </div>
</div>

@endsection
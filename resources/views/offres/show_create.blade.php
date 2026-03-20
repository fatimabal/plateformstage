{{-- resources/views/offres/show.blade.php --}}
@extends('layouts.app')
@section('title', $offre->titre)
@section('page-title', '💼 Détail de l\'offre')
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-1">{{ $offre->titre }}</h3>
                <p class="text-muted mb-3">
                    <i class="fas fa-building me-1"></i>{{ $offre->entreprise->nom_entreprise ?? $offre->entreprise->name }}
                    &nbsp;·&nbsp;<i class="fas fa-map-marker-alt me-1"></i>{{ $offre->lieu }}
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="p-2 text-center rounded" style="background:#f0f4f8;">
                            <i class="fas fa-clock text-primary"></i>
                            <div class="fw-bold">{{ $offre->duree_mois }} mois</div>
                            <div class="text-muted small">Durée</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 text-center rounded" style="background:#f0f4f8;">
                            <i class="fas fa-money-bill text-success"></i>
                            <div class="fw-bold">{{ number_format($offre->remuneration,0,',',' ') }}</div>
                            <div class="text-muted small">FCFA/mois</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 text-center rounded" style="background:#f0f4f8;">
                            <i class="fas fa-calendar text-warning"></i>
                            <div class="fw-bold">{{ $offre->date_debut->format('d/m/Y') }}</div>
                            <div class="text-muted small">Début</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 text-center rounded" style="background:#f0f4f8;">
                            <i class="fas fa-users text-info"></i>
                            <div class="fw-bold">{{ $offre->candidatures->count() }}</div>
                            <div class="text-muted small">Candidats</div>
                        </div>
                    </div>
                </div>
                <h6 class="fw-bold">Description du poste</h6>
                <p>{{ $offre->description }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Date limite de candidature</h6>
                <p class="text-danger fw-bold">{{ $offre->date_fin_candidature->format('d/m/Y') }}</p>

                @if(auth()->user()->isEtudiant())
                    @if($dejaPostule)
                        <div class="alert alert-info py-2 mb-0">
                            <i class="fas fa-check-circle me-1"></i>Candidature déjà envoyée
                        </div>
                    @elseif($offre->date_fin_candidature->isPast())
                        <div class="alert alert-warning py-2 mb-0">
                            <i class="fas fa-times me-1"></i>Date de clôture dépassée
                        </div>
                    @else
                        <a href="{{ route('candidatures.create', $offre) }}" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Postuler maintenant
                        </a>
                    @endif
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">À propos de l'entreprise</h6>
                <p class="fw-semibold mb-1">{{ $offre->entreprise->nom_entreprise ?? $offre->entreprise->name }}</p>
                <p class="text-muted small mb-1">{{ $offre->entreprise->secteur_activite }}</p>
                @if($offre->entreprise->site_web)
                <a href="{{ $offre->entreprise->site_web }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-globe me-1"></i>Site web
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


     <!-- resources/views/offres/create.blade.php -->
@extends('layouts.app')
@section('title', 'Publier une offre')
@section('page-title', '➕ Publier une offre de stage')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-body p-4">
<form action="{{ route('offres.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold">Titre du poste *</label>
            <input type="text" name="titre" class="form-control" value="{{ old('titre') }}"
                   placeholder="ex: Développeur Web Full Stack" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Domaine *</label>
            <input type="text" name="domaine" class="form-control" value="{{ old('domaine') }}"
                   placeholder="ex: Développement Web">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Durée (mois) *</label>
            <input type="number" name="duree_mois" class="form-control" value="{{ old('duree_mois', 3) }}" min="1" max="24">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Rémunération (FCFA)</label>
            <input type="number" name="remuneration" class="form-control" value="{{ old('remuneration', 0) }}" min="0">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Lieu *</label>
            <input type="text" name="lieu" class="form-control" value="{{ old('lieu') }}" placeholder="Dakar">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Date de début *</label>
            <input type="date" name="date_debut" class="form-control" value="{{ old('date_debut') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Clôture candidatures *</label>
            <input type="date" name="date_fin_candidature" class="form-control" value="{{ old('date_fin_candidature') }}">
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Description *</label>
            <textarea name="description" class="form-control" rows="6"
                      placeholder="Décrivez le poste, les tâches, les compétences requises...">{{ old('description') }}</textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-paper-plane me-2"></i>Soumettre l'offre
            </button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg ms-2">Annuler</a>
        </div>
    </div>
</form>
</div>
</div>
</div>
</div>
@endsection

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
                            <i class="fas fa-clock text-primary d-block mb-1"></i>
                            <div class="fw-bold">{{ $offre->duree_mois }} mois</div>
                            <div class="text-muted small">Durée</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 text-center rounded" style="background:#f0f4f8;">
                            <i class="fas fa-money-bill text-success d-block mb-1"></i>
                            <div class="fw-bold">{{ number_format($offre->remuneration,0,',',' ') }}</div>
                            <div class="text-muted small">FCFA/mois</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 text-center rounded" style="background:#f0f4f8;">
                            <i class="fas fa-calendar text-warning d-block mb-1"></i>
                            <div class="fw-bold">{{ $offre->date_debut->format('d/m/Y') }}</div>
                            <div class="text-muted small">Début</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 text-center rounded" style="background:#f0f4f8;">
                            <i class="fas fa-users text-info d-block mb-1"></i>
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
<div class="mt-3">
    <a href="{{ route('offres.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Retour aux offres
    </a>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Dashboard Étudiant')
@section('page-title', '🎓 Mon Espace Étudiant')
@section('content')
<div class="mb-3 p-3 rounded" style="background:linear-gradient(135deg,#1a3a5c,#254b73);color:#fff;">
    <h5 class="mb-0">Bonjour, {{ $user->name }} ! 👋</h5>
    <small>{{ $user->filiere }} - {{ $user->niveau }} | N° {{ $user->numero_etudiant ?? 'N/A' }}</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fas fa-briefcase"></i></div>
            <div>
                <div class="stat-value">{{ $data['offres_disponibles'] }}</div>
                <div class="stat-label">Offres disponibles</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fas fa-file-alt"></i></div>
            <div>
                <div class="stat-value">{{ $data['mes_candidatures'] }}</div>
                <div class="stat-label">Mes candidatures</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <a href="{{ route('offres.index') }}" class="stat-card text-decoration-none">
            <div class="stat-icon" style="background:#fef3c7;color:#92400e;"><i class="fas fa-search"></i></div>
            <div>
                <div class="stat-value" style="font-size:1rem;">Rechercher</div>
                <div class="stat-label">Trouver un stage</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-star me-2 text-warning"></i>Offres récentes
            </div>
            <div class="card-body p-0">
                @forelse($data['offres_recentes'] as $offre)
                <div class="p-3 border-bottom d-flex justify-content-between align-items-start">
                    <div>
                        <a href="{{ route('offres.show', $offre) }}" class="fw-semibold text-decoration-none text-dark">
                            {{ $offre->titre }}
                        </a>
                        <div class="text-muted small">
                            <i class="fas fa-building me-1"></i>{{ $offre->entreprise->nom_entreprise ?? $offre->entreprise->name }}
                            &nbsp;·&nbsp;<i class="fas fa-map-marker-alt me-1"></i>{{ $offre->lieu }}
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="text-success fw-semibold small">{{ number_format($offre->remuneration, 0, ',', ' ') }} FCFA</div>
                        <div class="text-muted small">{{ $offre->duree_mois }} mois</div>
                    </div>
                </div>
                @empty
                <p class="p-3 text-muted">Aucune offre disponible.</p>
                @endforelse
            </div>
            <div class="card-footer text-center p-2">
                <a href="{{ route('offres.index') }}" class="btn btn-sm btn-primary">Voir toutes les offres →</a>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-history me-2 text-info"></i>Mes candidatures récentes
            </div>
            <div class="card-body p-0">
                @forelse($data['candidatures_recentes'] as $c)
                <div class="p-3 border-bottom">
                    <div class="fw-semibold small">{{ $c->offre->titre }}</div>
                    <div class="text-muted small">{{ $c->offre->entreprise->nom_entreprise ?? $c->offre->entreprise->name }}</div>
                    <span class="badge badge-{{ $c->statut }} mt-1">{{ $c->statutLabel() }}</span>
                </div>
                @empty
                <div class="p-3">
                    <p class="text-muted small mb-2">Vous n'avez pas encore postulé.</p>
                    <a href="{{ route('offres.index') }}" class="btn btn-sm btn-accent">
                        <i class="fas fa-search me-1"></i>Chercher un stage
                    </a>
                </div>
                @endforelse
            </div>
            @if($data['mes_candidatures'] > 0)
            <div class="card-footer text-center p-2">
                <a href="{{ route('candidatures.etudiant') }}" class="btn btn-sm btn-outline-primary">Voir tout →</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

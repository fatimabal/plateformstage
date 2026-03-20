@extends('layouts.app')
@section('title', 'Dashboard Chef Département')
@section('page-title', '👨‍🏫 Espace Chef de Département')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;color:#92400e;"><i class="fas fa-clock"></i></div>
            <div>
                <div class="stat-value">{{ $data['candidatures_a_valider'] }}</div>
                <div class="stat-label">En attente de validation</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="stat-value">{{ $data['stages_en_cours'] }}</div>
                <div class="stat-label">Stages validés</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fas fa-graduation-cap"></i></div>
            <div>
                <div class="stat-value">{{ $data['total_etudiants'] }}</div>
                <div class="stat-label">Étudiants</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header p-3 d-flex justify-content-between align-items-center">
        <span><i class="fas fa-check-circle me-2 text-success"></i>Suivi des candidatures</span>
        <a href="{{ route('candidatures.chef') }}" class="btn btn-sm btn-primary">Voir tout</a>
    </div>
    <div class="card-body p-0">
        @forelse($data['candidatures_recentes'] as $c)
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-semibold">{{ $c->etudiant->name }}</div>
                <div class="text-muted small">
                    {{ $c->offre->titre }} · {{ $c->offre->entreprise->nom_entreprise ?? $c->offre->entreprise->name }}
                </div>
                <div class="text-muted small">{{ $c->etudiant->filiere }} - {{ $c->etudiant->niveau }}</div>
            </div>
            <div>
                @if($c->statut === 'accepte')
                <form action="{{ route('candidatures.valider', $c) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-success">
                        <i class="fas fa-check me-1"></i>Valider
                    </button>
                </form>
                @else
                <span class="badge" style="background:#d1fae5;color:#065f46;">
                    <i class="fas fa-check-circle me-1"></i>Validé
                </span>
                @endif
            </div>
        </div>
        @empty
        <div class="p-4 text-center text-muted">
            <i class="fas fa-check-circle fa-2x mb-2 text-success d-block"></i>
            Aucune candidature en attente de validation.
        </div>
        @endforelse
    </div>
</div>
@endsection
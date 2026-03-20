@extends('layouts.app')
@section('title', 'Offres de Stage')
@section('page-title', '💼 Offres de Stage')
@section('content')
@if(auth()->user()->isEntreprise())
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('offres.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Publier une offre
    </a>
</div>
@endif

<div class="row g-4">
    @forelse($offres as $offre)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="mb-0 fw-bold">{{ $offre->titre }}</h5>
                    <span class="badge" style="background:#d1fae5;color:#065f46;">{{ $offre->duree_mois }} mois</span>
                </div>
                <p class="text-muted small mb-2">
                    <i class="fas fa-building me-1"></i>{{ $offre->entreprise->nom_entreprise ?? $offre->entreprise->name }}
                    &nbsp;·&nbsp;<i class="fas fa-map-marker-alt me-1"></i>{{ $offre->lieu }}
                </p>
                <p class="text-muted small mb-3">
                    <i class="fas fa-tag me-1"></i>{{ $offre->domaine }}
                </p>
                <p class="mb-3" style="font-size:0.9rem;">{{ Str::limit($offre->description, 120) }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-success">{{ number_format($offre->remuneration, 0, ',', ' ') }} FCFA/mois</span>
                    <div>
                        <span class="text-muted small me-2">Clôture : {{ $offre->date_fin_candidature->format('d/m/Y') }}</span>
                        <a href="{{ route('offres.show', $offre) }}" class="btn btn-sm btn-primary">Voir →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <i class="fas fa-search fa-3x mb-3 d-block"></i>
        Aucune offre disponible pour le moment.
    </div>
    @endforelse
</div>
<div class="mt-4">{{ $offres->links() }}</div>
@endsection
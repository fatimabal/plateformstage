{{-- resources/views/dashboard/entreprise.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard Entreprise')
@section('page-title', '🏢 Espace Entreprise')
@section('content')
<div class="mb-3 p-3 rounded" style="background:linear-gradient(135deg,#1a3a5c,#254b73);color:#fff;">
    <h5 class="mb-0">{{ $user->nom_entreprise ?? $user->name }}</h5>
    <small>{{ $user->secteur_activite }} · {{ $user->adresse }}</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fas fa-briefcase"></i></div>
            <div>
                <div class="stat-value">{{ $data['mes_offres'] }}</div>
                <div class="stat-label">Mes offres publiées</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-value">{{ $data['candidatures_recues'] }}</div>
                <div class="stat-label">Candidatures reçues</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <a href="{{ route('offres.create') }}" class="stat-card text-decoration-none">
            <div class="stat-icon" style="background:#fef3c7;color:#92400e;"><i class="fas fa-plus"></i></div>
            <div>
                <div class="stat-value" style="font-size:1rem;">Publier</div>
                <div class="stat-label">Nouvelle offre</div>
            </div>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header p-3 d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list me-2"></i>Mes offres de stage</span>
        <a href="{{ route('offres.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Nouvelle offre
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Titre</th><th>Domaine</th><th>Lieu</th><th>Candidatures</th><th>Statut</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($data['mes_offres_liste'] as $offre)
                    <tr>
                        <td>{{ $offre->titre }}</td>
                        <td>{{ $offre->domaine }}</td>
                        <td>{{ $offre->lieu }}</td>
                        <td><span class="badge bg-info">{{ $offre->candidatures_count ?? 0 }}</span></td>
                        <td><span class="badge badge-{{ $offre->statut }}">{{ $offre->statutLabel() }}</span></td>
                        <td>
                            <a href="{{ route('offres.show', $offre) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('offres.edit', $offre) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted p-4">
                        Aucune offre publiée.
                        <a href="{{ route('offres.create') }}">Créer la première</a>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

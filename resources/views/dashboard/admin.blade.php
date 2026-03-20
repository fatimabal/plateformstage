@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', '🛡️ Tableau de bord Administrateur')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe; color:#1e40af;"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-value">{{ $data['total_users'] }}</div>
                <div class="stat-label">Utilisateurs total</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5; color:#065f46;"><i class="fas fa-graduation-cap"></i></div>
            <div>
                <div class="stat-value">{{ $data['total_etudiants'] }}</div>
                <div class="stat-label">Étudiants</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7; color:#92400e;"><i class="fas fa-building"></i></div>
            <div>
                <div class="stat-value">{{ $data['total_entreprises'] }}</div>
                <div class="stat-label">Entreprises</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3; color:#9d174d;"><i class="fas fa-briefcase"></i></div>
            <div>
                <div class="stat-value">{{ $data['total_offres'] }}</div>
                <div class="stat-label">Offres de stage</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header p-3 d-flex justify-content-between align-items-center">
                <span><i class="fas fa-clock me-2 text-warning"></i>En attente d'approbation</span>
                <span class="badge bg-warning text-dark">{{ $data['offres_en_attente'] }}</span>
            </div>
            <div class="card-body p-3">
                @if($data['offres_en_attente'] > 0)
                    <p class="text-muted mb-3">{{ $data['offres_en_attente'] }} offre(s) nécessitent votre approbation.</p>
                    <a href="{{ route('admin.offres') }}" class="btn btn-warning w-100">
                        <i class="fas fa-tasks me-2"></i>Gérer les offres
                    </a>
                @else
                    <p class="text-success mb-0"><i class="fas fa-check me-2"></i>Aucune offre en attente</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-3">
                <i class="fas fa-user-plus me-2 text-primary"></i>Derniers inscrits
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th><th>Email</th><th>Rôle</th><th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['derniers_users'] as $u)
                            <tr>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    <span class="badge" style="background:#e0e7ff;color:#3730a3">
                                        {{ ucfirst(str_replace('_',' ',$u->role)) }}
                                    </span>
                                </td>
                                <td>{{ $u->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer p-2 text-center">
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-primary">
                    Voir tous les utilisateurs →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

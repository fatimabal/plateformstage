{{-- resources/views/admin/users.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion Utilisateurs')
@section('page-title', '👥 Gestion des Utilisateurs')
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Infos</th><th>Inscription</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge" style="background:#e0e7ff;color:#3730a3">
                                {{ match($u->role) {
                                    'etudiant'         => '🎓 Étudiant',
                                    'entreprise'       => '🏢 Entreprise',
                                    'chef_departement' => '👨‍🏫 Chef Dépt',
                                    default            => $u->role
                                } }}
                            </span>
                        </td>
                        <td class="small text-muted">
                            @if($u->isEtudiant())   {{ $u->filiere }} - {{ $u->niveau }}
                            @elseif($u->isEntreprise()) {{ $u->nom_entreprise }}
                            @endif
                        </td>
                        <td>{{ $u->created_at->format('d/m/Y') }}</td>
                        <td>
                            <form action="{{ route('admin.users.delete', $u) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $users->links() }}
@endsection



@extends('layouts.app')
@section('title', 'Gérer les Offres')
@section('page-title', '📋 Gérer les Offres de Stage')
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Titre</th><th>Entreprise</th><th>Domaine</th><th>Lieu</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($offres as $offre)
                    <tr>
                        <td class="fw-semibold">{{ $offre->titre }}</td>
                        <td>{{ $offre->entreprise->nom_entreprise ?? $offre->entreprise->name }}</td>
                        <td>{{ $offre->domaine }}</td>
                        <td>{{ $offre->lieu }}</td>
                        <td><span class="badge badge-{{ $offre->statut }}">{{ $offre->statutLabel() }}</span></td>
                        <td>
                            @if($offre->statut === 'en_attente')
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.offres.approuver', $offre) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-check me-1"></i>Approuver
                                    </button>
                                </form>
                                <form action="{{ route('admin.offres.rejeter', $offre) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-times me-1"></i>Rejeter
                                    </button>
                                </form>
                            </div>
                            @else
                                <span class="text-muted small">Traité</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $offres->links() }}
@endsection

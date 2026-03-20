@extends('layouts.app')
@section('title', 'Gestion Utilisateurs')
@section('page-title', '👥 Gestion des Utilisateurs')
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Infos</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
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
                            @if($u->isEtudiant()) {{ $u->filiere }} - {{ $u->niveau }}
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
                    @empty
                    <tr><td colspan="6" class="text-center text-muted p-4">Aucun utilisateur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $users->links() }}
@endsection
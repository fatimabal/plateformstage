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
                    @forelse($offres as $offre)
                    <tr>
                        <td class="fw-semibold">{{ $offre->titre }}</td>
                        <td>{{ $offre->entreprise->nom_entreprise ?? $offre->entreprise->name }}</td>
                        <td>{{ $offre->domaine }}</td>
                        <td>{{ $offre->lieu }}</td>
                        <td>
                            <span class="badge badge-{{ $offre->statut }}">
                                {{ $offre->statutLabel() }}
                            </span>
                        </td>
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
                                <span class="text-muted small">Déjà traité</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted p-4">Aucune offre.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $offres->links() }}
@endsection
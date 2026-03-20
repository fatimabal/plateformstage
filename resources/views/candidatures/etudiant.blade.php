@extends('layouts.app')
@section('title', 'Mes Candidatures')
@section('page-title', '📋 Mes Candidatures')
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Offre</th><th>Entreprise</th><th>Domaine</th><th>Statut</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @forelse($candidatures as $c)
                    <tr>
                        <td>
                            <a href="{{ route('offres.show', $c->offre) }}" class="text-decoration-none fw-semibold">
                                {{ $c->offre->titre }}
                            </a>
                        </td>
                        <td>{{ $c->offre->entreprise->nom_entreprise ?? $c->offre->entreprise->name }}</td>
                        <td>{{ $c->offre->domaine }}</td>
                        <td>
                            <span class="badge badge-{{ $c->statut }}">{{ $c->statutLabel() }}</span>
                            @if($c->commentaire_entreprise)
                                <div class="text-muted small mt-1">{{ $c->commentaire_entreprise }}</div>
                            @endif
                        </td>
                        <td>{{ $c->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted p-5">
                            <i class="fas fa-file-alt fa-2x mb-2 d-block"></i>
                            Aucune candidature. <a href="{{ route('offres.index') }}">Trouver un stage</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $candidatures->links() }}
@endsection
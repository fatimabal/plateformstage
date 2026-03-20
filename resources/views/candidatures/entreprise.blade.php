@extends('layouts.app')
@section('title', 'Candidatures Reçues')
@section('page-title', '👥 Candidatures Reçues')
@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Étudiant</th><th>Offre</th><th>Lettre</th><th>Statut</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($candidatures as $c)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $c->etudiant->name }}</div>
                            <div class="text-muted small">{{ $c->etudiant->filiere }} {{ $c->etudiant->niveau }}</div>
                        </td>
                        <td>{{ $c->offre->titre }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                    data-bs-target="#modal{{ $c->id }}">
                                <i class="fas fa-eye"></i> Lire
                            </button>
                        </td>
                        <td><span class="badge badge-{{ $c->statut }}">{{ $c->statutLabel() }}</span></td>
                        <td>
                            @if($c->statut === 'en_attente')
                            <form action="{{ route('candidatures.decision', $c) }}" method="POST">
                                @csrf
                                <input type="hidden" name="decision" id="dec{{ $c->id }}" value="accepte">
                                <div class="d-flex gap-1">
                                    <input type="text" name="commentaire" class="form-control form-control-sm"
                                           placeholder="Commentaire..." style="max-width:150px;">
                                    <button type="submit" class="btn btn-sm btn-success"
                                            onclick="document.getElementById('dec{{ $c->id }}').value='accepte'">
                                        ✓ Accepter
                                    </button>
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="document.getElementById('dec{{ $c->id }}').value='refuse'">
                                        ✗ Refuser
                                    </button>
                                </div>
                            </form>
                            @else
                                <span class="text-muted small">Décision prise</span>
                            @endif
                        </td>
                    </tr>
                    <div class="modal fade" id="modal{{ $c->id }}">
                        <div class="modal-dialog"><div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title">Lettre - {{ $c->etudiant->name }}</h6>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">{{ $c->lettre_motivation }}</div>
                        </div></div>
                    </div>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted p-4">Aucune candidature reçue.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $candidatures->links() }}
@endsection
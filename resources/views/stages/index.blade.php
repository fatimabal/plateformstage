@extends('layouts.app')
@section('title', 'Suivi des Stages')
@section('page-title', '📊 Suivi des Stages')
@section('content')

@if($stages->count() > 0)
    @foreach($stages as $stage)
    <div class="card mb-3">
        <div class="card-body p-4">
            <div class="row align-items-start">
                <div class="col-md-5">
                    <h6 class="fw-bold mb-1">
                        {{ $stage->candidature->etudiant->name }}
                    </h6>
                    <div class="text-muted small mb-1">
                        <i class="fas fa-graduation-cap me-1"></i>
                        {{ $stage->candidature->etudiant->filiere }}
                        - {{ $stage->candidature->etudiant->niveau }}
                    </div>
                    <div class="text-muted small mb-1">
                        <i class="fas fa-briefcase me-1"></i>
                        {{ $stage->candidature->offre->titre }}
                    </div>
                    <div class="text-muted small mb-2">
                        <i class="fas fa-building me-1"></i>
                        {{ $stage->candidature->offre->entreprise->nom_entreprise ?? $stage->candidature->offre->entreprise->name }}
                    </div>
                    <div class="d-flex gap-3 small">
                        <span>
                            <i class="fas fa-calendar me-1 text-primary"></i>
                            Début : {{ $stage->date_debut->format('d/m/Y') }}
                        </span>
                        <span>
                            <i class="fas fa-calendar-check me-1 text-danger"></i>
                            Fin : {{ $stage->date_fin->format('d/m/Y') }}
                        </span>
                    </div>
                </div>

                <div class="col-md-7">
                    <form action="{{ route('stages.evaluer', $stage) }}" method="POST">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Statut</label>
                                <select name="statut" class="form-select form-select-sm">
                                    <option value="en_cours"  {{ $stage->statut == 'en_cours'  ? 'selected' : '' }}>En cours</option>
                                    <option value="termine"   {{ $stage->statut == 'termine'   ? 'selected' : '' }}>Terminé</option>
                                    <option value="abandonne" {{ $stage->statut == 'abandonne' ? 'selected' : '' }}>Abandonné</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Note /20</label>
                                <input type="number" name="note" class="form-control form-control-sm"
                                       min="0" max="20" value="{{ $stage->note }}" placeholder="ex: 15">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Maître de stage</label>
                                <input type="text" name="maitre_stage" class="form-control form-control-sm"
                                       value="{{ $stage->maitre_stage }}" placeholder="Nom du responsable">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Appréciation</label>
                                <textarea name="appreciation" class="form-control form-control-sm" rows="2"
                                          placeholder="Commentaire sur le stage de l'étudiant...">{{ $stage->appreciation }}</textarea>
                            </div>
                            <div class="col-12 d-flex justify-content-between align-items-center">
                                <span class="badge {{ $stage->statut == 'termine' ? 'bg-success' : ($stage->statut == 'abandonne' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ ucfirst(str_replace('_', ' ', $stage->statut)) }}
                                </span>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-save me-1"></i>Enregistrer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    {{ $stages->links() }}

@else
    <div class="card">
        <div class="card-body text-center text-muted p-5">
            <i class="fas fa-briefcase fa-3x mb-3 d-block"></i>
            <p>Aucun stage en cours pour le moment.</p>
            <small>Les stages apparaissent ici après validation des candidatures.</small>
        </div>
    </div>
@endif

@endsection
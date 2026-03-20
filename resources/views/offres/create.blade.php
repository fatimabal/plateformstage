@extends('layouts.app')
@section('title', 'Publier une offre')
@section('page-title', '➕ Publier une offre de stage')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card">
<div class="card-body p-4">
<form action="{{ route('offres.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold">Titre du poste *</label>
            <input type="text" name="titre" class="form-control" value="{{ old('titre') }}"
                   placeholder="ex: Développeur Web Full Stack" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Domaine *</label>
            <input type="text" name="domaine" class="form-control" value="{{ old('domaine') }}"
                   placeholder="ex: Développement Web" required>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Durée (mois) *</label>
            <input type="number" name="duree_mois" class="form-control"
                   value="{{ old('duree_mois', 3) }}" min="1" max="24" required>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Rémunération (FCFA)</label>
            <input type="number" name="remuneration" class="form-control"
                   value="{{ old('remuneration', 0) }}" min="0">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Lieu *</label>
            <input type="text" name="lieu" class="form-control"
                   value="{{ old('lieu') }}" placeholder="Dakar" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Date de début *</label>
            <input type="date" name="date_debut" class="form-control"
                   value="{{ old('date_debut') }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Clôture candidatures *</label>
            <input type="date" name="date_fin_candidature" class="form-control"
                   value="{{ old('date_fin_candidature') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Description *</label>
            <textarea name="description" class="form-control" rows="6" required
                placeholder="Décrivez le poste, les tâches, les compétences requises...">{{ old('description') }}</textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-paper-plane me-2"></i>Soumettre l'offre
            </button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg ms-2">Annuler</a>
        </div>
    </div>
</form>
</div>
</div>
</div>
</div>
@endsection
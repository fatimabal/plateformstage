@extends('layouts.app')
@section('title', 'Postuler')
@section('page-title', '📝 Postuler à l\'offre')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
    <div class="card mb-3" style="border-left:4px solid #1a3a5c;">
        <div class="card-body p-3">
            <h6 class="fw-bold mb-0">{{ $offre->titre }}</h6>
            <p class="text-muted mb-0 small">
                {{ $offre->entreprise->nom_entreprise ?? $offre->entreprise->name }}
                · {{ $offre->lieu }} · {{ $offre->duree_mois }} mois
            </p>
        </div>
    </div>
    <div class="card">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Votre candidature</h6>
            <form action="{{ route('candidatures.store', $offre) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">Lettre de motivation *</label>
                    <textarea name="lettre_motivation" class="form-control" rows="10"
                        placeholder="Présentez-vous et expliquez votre intérêt pour ce stage... (minimum 100 caractères)">{{ old('lettre_motivation') }}</textarea>
                    <div class="form-text">Minimum 100 caractères</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane me-2"></i>Envoyer ma candidature
                    </button>
                    <a href="{{ route('offres.show', $offre) }}" class="btn btn-outline-secondary btn-lg">Retour</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
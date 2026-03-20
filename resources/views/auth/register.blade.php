@extends('layouts.app')
@section('title', "S'inscrire")
@section('content')
<div style="min-height:100vh; background: linear-gradient(135deg, #1a3a5c 0%, #254b73 100%);
     display:flex; align-items:center; justify-content:center; padding: 20px;">
    <div style="width:100%; max-width:500px;">
        <div class="text-center mb-4">
            <h3 style="color:#fff;font-weight:700;">Créer un compte</h3>
        </div>
        <div class="card p-4">
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $e) {{ $e }}<br> @endforeach
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" id="registerForm">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nom complet</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Confirmer MDP</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Je suis</label>
                        <select name="role" class="form-select" id="roleSelect" required>
                            <option value="">-- Choisir --</option>
                            <option value="etudiant" {{ old('role')=='etudiant'?'selected':'' }}>🎓 Étudiant</option>
                            <option value="entreprise" {{ old('role')=='entreprise'?'selected':'' }}>🏢 Entreprise</option>
                        </select>
                    </div>

                    <!-- Champs Étudiant  -->
                    <div class="col-12" id="etudiantFields" style="display:none">
                        <div class="p-3 rounded" style="background:#f8fafc;border:1px dashed #cbd5e1">
                            <p class="fw-semibold mb-2 text-primary">Informations Étudiant</p>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="text" name="filiere" class="form-control" placeholder="Filière (ex: Informatique)">
                                </div>
                                <div class="col-md-3">
                                    <select name="niveau" class="form-select">
                                        <option value="">Niveau</option>
                                        <option>L1</option><option>L2</option><option>L3</option>
                                        <option>M1</option><option>M2</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="numero_etudiant" class="form-control" placeholder="N° étudiant">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Champs Entreprise  -->
                    <div class="col-12" id="entrepriseFields" style="display:none">
                        <div class="p-3 rounded" style="background:#f8fafc;border:1px dashed #cbd5e1">
                            <p class="fw-semibold mb-2 text-primary">Informations Entreprise</p>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="text" name="nom_entreprise" class="form-control" placeholder="Nom de l'entreprise">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="secteur_activite" class="form-control" placeholder="Secteur d'activité">
                                </div>
                                <div class="col-12">
                                    <input type="text" name="site_web" class="form-control" placeholder="Site web (optionnel)">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-user-plus me-2"></i>Créer mon compte
                        </button>
                    </div>
                </div>
            </form>
            <hr>
            <p class="text-center mb-0">Déjà inscrit ?
                <a href="{{ route('login') }}" class="text-primary fw-semibold">Se connecter</a>
            </p>
        </div>
    </div>
</div>
<script>
document.getElementById('roleSelect').addEventListener('change', function() {
    document.getElementById('etudiantFields').style.display = this.value === 'etudiant' ? '' : 'none';
    document.getElementById('entrepriseFields').style.display = this.value === 'entreprise' ? '' : 'none';
});
const role = '{{ old("role") }}';
if (role) {
    document.getElementById('roleSelect').value = role;
    document.getElementById('roleSelect').dispatchEvent(new Event('change'));
}
</script>
@endsection

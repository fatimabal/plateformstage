@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<div style="min-height:100vh; background: linear-gradient(135deg, #1a3a5c 0%, #254b73 100%);
     display:flex; align-items:center; justify-content:center; padding: 20px;">
    <div style="width:100%; max-width:420px;">
        <div class="text-center mb-4">
            <div style="width:70px;height:70px;background:rgba(255,255,255,0.1);border-radius:50%;
                 display:flex;align-items:center;justify-content:center;margin:0 auto 15px;font-size:2rem;">
                🎓
            </div>
            <h3 style="color:#fff;font-weight:700;">Plateforme de Stage</h3>
            <p style="color:rgba(255,255,255,0.6);">Connectez-vous à votre espace</p>
        </div>

        <div class="card p-4">
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $e) {{ $e }}<br> @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg"
                           placeholder="votre@email.com" value="{{ old('email') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Mot de passe</label>
                    <input type="password" name="password" class="form-control form-control-lg"
                           placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                </button>
            </form>

            <hr>
            <p class="text-center mb-0">Pas de compte ?
                <a href="{{ route('register') }}" class="text-primary fw-semibold">S'inscrire</a>
            </p>
        </div>

      
    </div>
</div>
@endsection

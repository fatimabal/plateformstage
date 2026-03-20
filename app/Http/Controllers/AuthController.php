<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:6|confirmed',
            'role'       => 'required|in:etudiant,entreprise',
            // Étudiant
            'filiere'          => 'nullable|string',
            'niveau'           => 'nullable|string',
            'numero_etudiant'  => 'nullable|string',
            // Entreprise
            'nom_entreprise'   => 'nullable|string',
            'secteur_activite' => 'nullable|string',
        ]);

        $user = User::create([
            'name'             => $request->name,
            'email'            => $request->email,
            'password'         => Hash::make($request->password),
            'role'             => $request->role,
            'telephone'        => $request->telephone,
            'filiere'          => $request->filiere,
            'niveau'           => $request->niveau,
            'numero_etudiant'  => $request->numero_etudiant,
            'nom_entreprise'   => $request->nom_entreprise,
            'secteur_activite' => $request->secteur_activite,
        ]);

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Bienvenue ' . $user->name . ' !');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }
}

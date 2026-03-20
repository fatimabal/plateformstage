<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OffreStage;
use Illuminate\Http\Request;
use App\Models\Offre;

class AdminController extends Controller
{


    public function users()
    {
        $users = User::where('role', '!=', 'admin')->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }
    

    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }

    public function offres()
    {
        $offres = OffreStage::with('entreprise')->latest()->paginate(15);
        return view('admin.offres', compact('offres'));
    }


    public function approuverOffre(OffreStage $offre)
    {
        $offre->update(['statut' => 'approuve']);
        return back()->with('success', 'Offre approuvée ! Elle est maintenant visible par les étudiants.');
    }

    public function rejeterOffre(OffreStage $offre)
    {
        $offre->update(['statut' => 'rejete']);
        return back()->with('success', 'Offre rejetée.');
    }

    
}
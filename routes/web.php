<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OffreStageController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StageController;

Route::post('/admin/offres/{offre}/approuver', [AdminController::class, 'approuverOffre'])
    ->name('admin.offres.approuver');

Route::post('/admin/offres/{offre}/rejeter', [AdminController::class, 'rejeterOffre'])
    ->name('admin.offres.rejeter');
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.post');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/offres',         [OffreStageController::class, 'index'])->name('offres.index');
    Route::get('/offres/{offre}', [OffreStageController::class, 'show'])->name('offres.show');

    // Routes Étudiant
    Route::middleware('role:etudiant')->group(function () {
        Route::get('/etudiant/candidatures',        [CandidatureController::class, 'indexEtudiant'])->name('candidatures.etudiant');
        Route::get('/offres/{offre}/postuler',      [CandidatureController::class, 'create'])->name('candidatures.create');
        Route::post('/offres/{offre}/postuler',     [CandidatureController::class, 'store'])->name('candidatures.store');
    });

    // Routes Entreprise
    Route::middleware('role:entreprise')->group(function () {
        Route::get('/entreprise/candidatures',         [CandidatureController::class, 'indexEntreprise'])->name('candidatures.entreprise');
        Route::post('/candidatures/{candidature}/decision', [CandidatureController::class, 'decisionEntreprise'])->name('candidatures.decision');
        Route::get('/mes-offres/create',               [OffreStageController::class, 'create'])->name('offres.create');
        Route::post('/mes-offres',                     [OffreStageController::class, 'store'])->name('offres.store');
        Route::get('/mes-offres/{offre}/edit',         [OffreStageController::class, 'edit'])->name('offres.edit');
        Route::put('/mes-offres/{offre}',              [OffreStageController::class, 'update'])->name('offres.update');
    });

    // Routes Chef Département
    Route::middleware('role:chef_departement')->group(function () {
        Route::get('/validations',                          [CandidatureController::class, 'indexChef'])->name('candidatures.chef');
        Route::post('/candidatures/{candidature}/valider', [CandidatureController::class, 'validerChef'])->name('candidatures.valider');
    });

    // Routes Admin
    Route::middleware('role:chef_departement')->group(function () {
    Route::get('/validations',                              [CandidatureController::class, 'indexChef'])->name('candidatures.chef');
    Route::post('/candidatures/{candidature}/valider',      [CandidatureController::class, 'validerChef'])->name('candidatures.valider');
    Route::get('/stages',                                   [StageController::class, 'index'])->name('stages.index');
    Route::post('/stages/{stage}/evaluer',                  [StageController::class, 'evaluer'])->name('stages.evaluer');
});
});
Route::get('/admin/users', function () {
    return view('admin.users');
})->name('admin.users');
Route::get('/admin/offres', function () {
    return view('admin.offres');
})->name('admin.offres');
Route::get('/admin/offres', [AdminController::class, 'offres'])->name('admin.offres');

Route::get('/admin/users', [AdminController::class, 'users'])
    ->name('admin.users');

Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])
    ->name('admin.users.delete');
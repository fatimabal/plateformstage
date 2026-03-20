<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\OffreStage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@stage.com'],
            ['name' => 'Administrateur', 'password' => Hash::make('passer'), 'role' => 'admin']
        );

        User::firstOrCreate(
            ['email' => 'chef@gmail.com'],
            [
                'name'     => 'El hadj Mor DIAW',  
                'password' => Hash::make('passer'), 
                'role'     => 'chef_departement',
                'filiere'  => 'Informatique',
            ]
        );

        $entreprise = User::firstOrCreate(
            ['email' => 'entreprise@stage.com'],
            [
                'name'             => 'Mamadou Sow',
                'password'         => Hash::make('passer'),
                'role'             => 'entreprise',
                'nom_entreprise'   => 'Tech Sénégal SARL',
                'secteur_activite' => 'Informatique',
                'adresse'          => 'Dakar, Plateau',
            ]
        );

        User::firstOrCreate(
            ['email' => 'etudiant@stage.com'],
            [
                'name'            => 'Fatou Ndiaye',
                'password'        => Hash::make('password'),
                'role'            => 'etudiant',
                'filiere'         => 'Informatique',
                'niveau'          => 'L3',
                'numero_etudiant' => '20-00001',
            ]
        );

        if (OffreStage::count() === 0) {
            OffreStage::create([
                'entreprise_id'        => $entreprise->id,
                'titre'                => 'Développeur Web Full Stack',
                'description'          => 'Stage en développement web avec Laravel et Vue.js.',
                'domaine'              => 'Développement Web',
                'duree_mois'           => 3,
                'date_debut'           => now()->addMonth(),
                'date_fin_candidature' => now()->addWeeks(2),
                'lieu'                 => 'Dakar',
                'remuneration'         => 150000,
                'statut'               => 'approuve',
            ]);
        }
    }
}
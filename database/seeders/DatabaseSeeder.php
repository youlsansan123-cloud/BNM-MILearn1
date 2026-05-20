<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'nom' => 'Utilisateur',
            'prenom' => 'Test',
            'role' => 'administrateur',
            'identifiant' => 'ADMIN001',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $etudiant = User::updateOrCreate([
            'email' => 'etudiant@example.com',
        ], [
            'nom' => 'Etudiant',
            'prenom' => 'Test',
            'role' => 'etudiant',
            'identifiant' => 'ETU001',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $enseignant = User::updateOrCreate([
            'email' => 'enseignant@example.com',
        ], [
            'nom' => 'Enseignant',
            'prenom' => 'Test',
            'role' => 'enseignant',
            'identifiant' => 'ENS001',
            'specialite' => 'Mathematiques',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $modules = [
            ['code' => 'INF101', 'intitule' => 'Introduction a l informatique', 'niveau' => 'L1'],
            ['code' => 'MAT201', 'intitule' => 'Analyse mathematique', 'niveau' => 'L2'],
            ['code' => 'MIA301', 'intitule' => 'Systemes d information MIAGE', 'niveau' => 'L3'],
            ['code' => 'ACT401', 'intitule' => 'Probabilites pour l actuariat', 'niveau' => 'M1'],
            ['code' => 'MEC501', 'intitule' => 'Modelisation mecanique', 'niveau' => 'M2'],
        ];

        foreach ($modules as $module) {
            Module::updateOrCreate(
                ['code' => $module['code']],
                [
                    'intitule' => $module['intitule'],
                    'niveau' => $module['niveau'],
                    'responsable_id' => $enseignant->id ?? $admin->id ?? $etudiant->id,
                ]
            );
        }
    }
}

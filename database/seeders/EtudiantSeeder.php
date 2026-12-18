<?php

namespace Database\Seeders;

use App\Models\Etudiant;
use Illuminate\Database\Seeder;

class EtudiantSeeder extends Seeder
{
    public function run(): void
    {
        $etudiants = [
            ['matricule' => 'ETU001', 'nom' => 'Randria',     'prenom' => 'Fanja', 'email' => 'fanja.randria@example.com'],
            ['matricule' => 'ETU002', 'nom' => 'Rabe',        'prenom' => 'Toky',  'email' => 'toky.rabe@example.com'],
            ['matricule' => 'ETU003', 'nom' => 'Razafy',      'prenom' => 'Lala',  'email' => 'lala.razafy@example.com'],
            ['matricule' => 'ETU004', 'nom' => 'Ramanantsoa', 'prenom' => 'Naina', 'email' => 'naina.ramanantsoa@example.com'],
        ];

        foreach ($etudiants as $e) {
            Etudiant::create($e);
        }
    }
}

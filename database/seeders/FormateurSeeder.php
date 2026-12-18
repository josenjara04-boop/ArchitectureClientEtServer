<?php

namespace Database\Seeders;

use App\Models\Formateur;
use Illuminate\Database\Seeder;

class FormateurSeeder extends Seeder
{
    public function run(): void
    {
        $formateurs = [
            ['nom' => 'Rakoto',     'prenom' => 'Jean',   'email' => 'jean.rakoto@example.com',       'specialite' => 'Développement web'],
            ['nom' => 'Rasoanaivo', 'prenom' => 'Hanta',  'email' => 'hanta.rasoanaivo@example.com',  'specialite' => 'Bases de données'],
            ['nom' => 'Andria',     'prenom' => 'Michel', 'email' => 'michel.andria@example.com',     'specialite' => 'Réseaux'],
        ];

        foreach ($formateurs as $f) {
            Formateur::create($f);
        }
    }
}

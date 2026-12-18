<?php

namespace Database\Seeders;

use App\Models\Cours;
use Illuminate\Database\Seeder;

class CoursSeeder extends Seeder
{
    public function run(): void
    {
        $cours = [
            ['titre' => 'PHP orienté objet',    'description' => 'Classes, héritage, interfaces.',     'duree_heures' => 30, 'formateur_id' => 1],
            ['titre' => 'Laravel avancé',        'description' => 'Eloquent, API, tests.',              'duree_heures' => 40, 'formateur_id' => 1],
            ['titre' => 'SQL et modélisation',   'description' => 'MCD, MLD, requêtes complexes.',      'duree_heures' => 35, 'formateur_id' => 2],
            ['titre' => 'Administration MySQL',  'description' => 'Index, sauvegardes, sécurité.',      'duree_heures' => 20, 'formateur_id' => 2],
            ['titre' => 'Réseaux informatiques', 'description' => 'TCP/IP, routage, sous-réseaux.',     'duree_heures' => 45, 'formateur_id' => 3],
        ];

        foreach ($cours as $c) {
            Cours::create($c);
        }
    }
}

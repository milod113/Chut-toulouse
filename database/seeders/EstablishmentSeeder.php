<?php

namespace Database\Seeders;

use App\Models\Establishment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EstablishmentSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Hôpital Central', '10 rue des Exemples, 00000 Ville', 'Site principal regroupant les urgences, la chirurgie et les plateaux techniques.'],
            ['Hôpital des Enfants', '12 allée des Tilleuls, 00000 Ville', 'Pédiatrie, chirurgie pédiatrique et urgences pédiatriques.'],
            ['Institut du Cancer', '3 boulevard de la Recherche, 00000 Ville', 'Prise en charge des cancers, radiothérapie et recherche clinique.'],
            ['Hôpital Nord', '45 chemin du Parc, 00000 Ville', 'Médecine, gériatrie et soins de suite et de réadaptation.'],
            ['Maternité Les Lilas', '8 rue des Lilas, 00000 Ville', 'Gynécologie, obstétrique et néonatologie.'],
        ];

        foreach ($items as $i => [$name, $address, $description]) {
            Establishment::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'address' => $address,
                'phone' => '01 23 45 6' . $i . ' 00',
                'description' => $description,
                'image' => 'images/card-etablissement.svg',
            ]);
        }
    }
}

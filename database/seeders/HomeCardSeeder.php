<?php

namespace Database\Seeders;

use App\Models\HomeCard;
use Illuminate\Database\Seeder;

class HomeCardSeeder extends Seeder
{
    /**
     * Cartes de la page d'accueil. color = primary (bleu pétrole) ou secondary (sarcelle).
     */
    public function run(): void
    {
        HomeCard::truncate();

        $cards = [
            ['Rechercher un personnel de santé', '/professionnels', 'images/card-personnel.svg', 'primary'],
            ['Rechercher un service médical', '/services', 'images/card-service.svg', 'secondary'],
            ['Accéder à un établissement', '/etablissements', 'images/card-etablissement.svg', 'primary'],
            ['Préparer mon hospitalisation', '/en-construction', 'images/card-hospitalisation.svg', 'secondary'],
            ['Prendre rendez-vous', '/en-construction', 'images/card-rdv.svg', 'primary'],
            ['Nous rejoindre', '/en-construction', 'images/card-recrutement.svg', 'secondary'],
        ];

        foreach ($cards as $i => [$title, $url, $image, $color]) {
            HomeCard::create(compact('title', 'url', 'image', 'color') + ['sort_order' => $i]);
        }
    }
}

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
        // Les éléments modifiés dans l’administration ne sont jamais remplacés.
        if (HomeCard::exists()) {
            return;
        }

        $cards = [
            ['Rechercher un personnel de santé', '/professionnels', 'images/card-personnel.jpg', 'primary'],
            ['Rechercher un service médical', '/services', 'images/card-service.jpg', 'secondary'],
            ['Accéder à un établissement', '/etablissements', 'images/card-etablissement.jpg', 'primary'],
            ['Préparer mon hospitalisation', '/pages/preparer-mon-hospitalisation', 'images/card-hospitalisation.jpg', 'secondary'],
            ['Prendre rendez-vous', '/pages/prendre-rendez-vous', 'images/card-rdv.jpg', 'primary'],
            ['Nous rejoindre', '/pages/recrutement', 'images/card-recrutement.jpg', 'secondary'],
        ];

        foreach ($cards as $i => [$title, $url, $image, $color]) {
            HomeCard::create(compact('title', 'url', 'image', 'color') + ['sort_order' => $i]);
        }
    }
}

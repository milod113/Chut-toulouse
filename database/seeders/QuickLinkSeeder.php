<?php

namespace Database\Seeders;

use App\Models\QuickLink;
use Illuminate\Database\Seeder;

class QuickLinkSeeder extends Seeder
{
    /**
     * Icônes disponibles : calendar, phone, map, euro, document, heart, users, search
     */
    public function run(): void
    {
        // Les éléments modifiés dans l’administration ne sont jamais remplacés.
        if (QuickLink::exists()) {
            return;
        }

        $links = [
            ['Prendre rendez-vous', '/pages/prendre-rendez-vous', 'calendar'],
            ['Urgences', '/pages/urgences', 'phone'],
            ['Plans et accès', '/etablissements', 'map'],
            ['Payer ma facture', '/pages/payer-ma-facture', 'document'],
            ['Demander mon dossier médical', '/pages/demander-mon-dossier-medical', 'document'],
            ['Nous contacter', '/contact', 'phone'],
            ['Offres d’emploi', '/pages/recrutement', 'users'],
            ['Trouver un service', '/services', 'search'],
        ];

        foreach ($links as $i => [$label, $url, $icon]) {
            QuickLink::create(compact('label', 'url', 'icon') + ['sort_order' => $i]);
        }
    }
}

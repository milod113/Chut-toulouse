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
        QuickLink::truncate();

        $links = [
            ['Prendre rendez-vous', '/en-construction', 'calendar'],
            ['Urgences', '/en-construction', 'phone'],
            ['Plans et accès', '/etablissements', 'map'],
            ['Payer ma facture', '/en-construction', 'euro'],
            ['Demander mon dossier médical', '/en-construction', 'document'],
            ['Faire un don', '/en-construction', 'heart'],
            ['Offres d’emploi', '/en-construction', 'users'],
            ['Trouver un service', '/services', 'search'],
        ];

        foreach ($links as $i => [$label, $url, $icon]) {
            QuickLink::create(compact('label', 'url', 'icon') + ['sort_order' => $i]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Establishment;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $byName = Establishment::pluck('id', 'name');

        // [nom, catégorie (pôle), établissement]
        $services = [
            ['Cardiologie', 'Cœur et vaisseaux', 'Hôpital Central'],
            ['Chirurgie vasculaire', 'Cœur et vaisseaux', 'Hôpital Central'],
            ['Neurologie', 'Neurosciences', 'Hôpital Central'],
            ['Neurochirurgie', 'Neurosciences', 'Hôpital Central'],
            ['Urgences adultes', 'Urgences', 'Hôpital Central'],
            ['Urgences pédiatriques', 'Urgences', 'Hôpital des Enfants'],
            ['Pédiatrie générale', 'Enfants', 'Hôpital des Enfants'],
            ['Chirurgie pédiatrique', 'Enfants', 'Hôpital des Enfants'],
            ['Oncologie médicale', 'Cancérologie', 'Institut du Cancer'],
            ['Radiothérapie', 'Cancérologie', 'Institut du Cancer'],
            ['Hématologie', 'Cancérologie', 'Institut du Cancer'],
            ['Gériatrie', 'Gériatrie', 'Hôpital Nord'],
            ['Médecine physique et réadaptation', 'Réadaptation', 'Hôpital Nord'],
            ['Pneumologie', 'Voies respiratoires', 'Hôpital Nord'],
            ['Gynécologie', 'Femme-mère-enfant', 'Maternité Les Lilas'],
            ['Obstétrique', 'Femme-mère-enfant', 'Maternité Les Lilas'],
            ['Néonatologie', 'Femme-mère-enfant', 'Maternité Les Lilas'],
            ['Dermatologie', 'Médecine', 'Hôpital Central'],
            ['Ophtalmologie', 'Tête et cou', 'Hôpital Central'],
            ['ORL', 'Tête et cou', 'Hôpital Central'],
        ];

        foreach ($services as $i => [$name, $category, $establishment]) {
            Service::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'category' => $category,
                'description' => "Le service de {$name} accueille les patients en consultation et en hospitalisation. Texte d'exemple à remplacer.",
                'phone' => '01 23 45 ' . str_pad((string) (10 + $i), 2, '0', STR_PAD_LEFT) . ' 00',
                'establishment_id' => $byName[$establishment] ?? null,
            ]);
        }
    }
}

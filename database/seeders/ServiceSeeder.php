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
        // Liste partielle (l'établissement compte 44 services et laboratoires) : à compléter.
        // [nom, pôle]
        $services = [
            ['Oncologie médicale', 'Cancérologie'],
            ['Cardiologie', 'Cœur et vaisseaux'],
            ['Chirurgie générale', 'Chirurgie'],
            ['Neurochirurgie', 'Neurosciences'],
            ['Dermatologie', 'Médecine'],
            ['Gastro-entérologie', 'Médecine'],
            ['Pneumo-phtisiologie', 'Médecine'],
            ['Gynécologie-obstétrique', 'Femme-mère-enfant'],
            ['Imagerie médicale', 'Imagerie'],
        ];

        $establishmentId = Establishment::value('id');

        foreach ($services as [$name, $category]) {
            Service::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'category' => $category,
                'description' => 'Pour tout renseignement sur ce service, contactez le standard du CHU.',
                'establishment_id' => $establishmentId,
            ]);
        }
    }
}

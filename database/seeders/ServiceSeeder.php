<?php

namespace Database\Seeders;

use App\Models\Establishment;
use App\Models\Pole;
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
            ['Hématologie', 'Médecine'],
            ['Médecine physique et réadaptation', 'Médecine'],
        ];

        $establishmentId = Establishment::value('id');

        // Les pôles de départ sont numérotés dans l’ordre alphabétique.
        $poles = collect($services)->pluck(1)->unique()->sortBy(fn (string $name): string => Str::ascii($name))->values();

        foreach ($poles as $position => $category) {
            Pole::firstOrCreate(['name' => $category], ['slug' => Str::slug($category), 'sort_order' => $position + 1]);
        }

        foreach ($services as [$name, $category]) {
            $pole = Pole::firstWhere('name', $category);

            Service::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'pole_id' => $pole->id,
                'description' => 'Pour tout renseignement sur ce service, contactez le standard du CHU.',
                'establishment_id' => $establishmentId,
            ]);
        }
    }
}

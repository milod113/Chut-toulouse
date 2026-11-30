<?php

namespace Database\Seeders;

use App\Models\Practitioner;
use App\Models\Service;
use Illuminate\Database\Seeder;

class PractitionerSeeder extends Seeder
{
    /**
     * Noms fictifs, à remplacer par l'annuaire réel.
     */
    public function run(): void
    {
        Practitioner::truncate();

        $firstNames = ['Camille', 'Julien', 'Sarah', 'Nicolas', 'Inès', 'Thomas', 'Léa', 'Karim', 'Emma', 'Hugo'];
        $lastNames = ['Martin', 'Bernard', 'Durand', 'Petit', 'Moreau', 'Laurent', 'Garcia', 'Roux', 'Fournier', 'Mercier'];

        foreach (Service::all() as $i => $service) {
            foreach ([0, 1] as $j) {
                $k = ($i * 2 + $j) % 10;
                Practitioner::create([
                    'title' => $j === 0 ? 'Pr' : 'Dr',
                    'first_name' => $firstNames[$k],
                    'last_name' => $lastNames[($k + $i) % 10],
                    'specialty' => $service->name,
                    'service_id' => $service->id,
                ]);
            }
        }
    }
}

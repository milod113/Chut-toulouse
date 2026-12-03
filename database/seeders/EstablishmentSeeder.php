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
            ['CHU Dr Tidjani Damerdji', config('hopital.address'), 'Centre hospitalo-universitaire de Tlemcen. Entrée, parking et sanitaires accessibles en fauteuil roulant.'],
        ];

        foreach ($items as [$name, $address, $description]) {
            Establishment::firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'address' => $address,
                'phone' => config('hopital.phone'),
                'description' => $description,
                'image' => 'images/card-etablissement.svg',
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HomeCardSeeder::class,
            QuickLinkSeeder::class,
            EstablishmentSeeder::class,
            ServiceSeeder::class,
            PractitionerSeeder::class,
            ArticleSeeder::class,
            DirectionSeeder::class,
            PageSeeder::class,
            ArabicContentSeeder::class,
            GeneralSurgerySeeder::class,
            ServiceStarterSeeder::class,
            SiteContentSeeder::class,
        ]);
    }
}

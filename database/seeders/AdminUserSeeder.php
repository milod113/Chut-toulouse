<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Compte administrateur par défaut. Changez le mot de passe après la
     * première connexion (menu "Mon profil"), ou définissez ADMIN_EMAIL et
     * ADMIN_PASSWORD dans le fichier .env avant de lancer les seeders.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@exemple.fr')],
            ['name' => 'Administrateur', 'password' => env('ADMIN_PASSWORD', 'password')]
        );
    }
}

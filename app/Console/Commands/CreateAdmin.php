<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('app:create-admin {email} {--name=Administrateur}')]
#[Description('Crée un compte administrateur, ou réinitialise son mot de passe')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $email = Str::lower($this->argument('email'));

        if (Validator::make(['email' => $email], ['email' => ['required', 'email']])->fails()) {
            $this->error('Adresse e-mail non valide.');

            return self::FAILURE;
        }

        $password = $this->input->isInteractive()
            ? (string) $this->secret('Mot de passe (laisser vide pour en générer un)')
            : '';

        $generated = $password === '';

        if ($generated) {
            $password = Str::password(16, symbols: false);
        } elseif (Str::length($password) < 10) {
            $this->error('Le mot de passe doit contenir au moins 10 caractères.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => $this->option('name'),
            'password' => $password,
            'is_admin' => true,
        ])->save();

        $this->info("Compte administrateur enregistré : {$email}");

        if ($generated) {
            $this->line("Mot de passe : {$password}");
        }

        return self::SUCCESS;
    }
}

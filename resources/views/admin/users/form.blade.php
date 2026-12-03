@extends('layouts.admin')
@section('title', 'Compte')

@section('content')
<x-admin.form resource="users" :model="$user" title="compte">
    <x-admin.field name="name" label="Nom complet" :value="$user->name" required />
    <x-admin.field name="email" label="Adresse e-mail (identifiant de connexion)" type="email" :value="$user->email" required autocomplete="off" />
    <x-admin.field name="service_id" label="Service géré (pour un chef de service)" type="select" :options="$services" :value="$user->service_id" />
    <x-admin.field name="direction_id" label="Direction gérée (pour une direction)" type="select" :options="$directions" :value="$user->direction_id" />
    <x-admin.field name="password" :label="$user->exists ? 'Nouveau mot de passe (laisser vide pour ne pas changer)' : 'Mot de passe (10 caractères minimum)'" type="password" autocomplete="new-password" />
    <p class="admin-help">Choisissez un service ou une direction. Ce compte pourra modifier uniquement sa fiche, avec validation par l’administrateur.</p>
</x-admin.form>
@endsection

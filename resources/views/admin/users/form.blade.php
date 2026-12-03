@extends('layouts.admin')
@section('title', 'Compte')

@section('content')
<x-admin.form resource="users" :model="$user" title="compte de chef de service">
    <x-admin.field name="name" label="Nom complet" :value="$user->name" required />
    <x-admin.field name="email" label="Adresse e-mail (identifiant de connexion)" type="email" :value="$user->email" required autocomplete="off" />
    <x-admin.field name="service_id" label="Service géré" type="select" :options="$services" :value="$user->service_id" required />
    <x-admin.field name="password" :label="$user->exists ? 'Nouveau mot de passe (laisser vide pour ne pas changer)' : 'Mot de passe (10 caractères minimum)'" type="password" autocomplete="new-password" />
    <p class="admin-help">Ce compte pourra modifier uniquement la fiche de ce service : présentation, unités, personnel, actes, travaux et publications.</p>
</x-admin.form>
@endsection

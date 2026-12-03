@extends('layouts.admin')
@section('title', 'Service')

@section('content')
@cannot('admin')
    <p class="admin-status">Vos modifications sont publiées après validation par l’administrateur. <a href="{{ route('admin.changes.index') }}">Voir mes demandes</a></p>
@endcannot
<x-admin.form resource="services" :model="$service" title="service">
    @if ($service->exists)
        <x-slot:tabs><x-admin.service-tabs :service="$service" /></x-slot:tabs>
    @endif
    @can('admin')
        <x-admin.field name="name" label="Nom" :value="$service->name" required />
    @endcan
    @can('admin')
        <x-admin.field name="pole_id" label="Pôle" type="select" :options="$poles" :value="$service->pole_id" />
        <p class="admin-help">Le pôle manque ? <a href="{{ route('admin.poles.create') }}">Créez-le dans Pôles</a>, puis revenez ici.</p>
    @endcan
    <x-admin.field name="phone" label="Téléphone" :value="$service->phone" />
    @can('admin')
        <x-admin.field name="establishment_id" label="Établissement" :value="$service->establishment_id" type="select" :options="$establishments" />
    @endcan
    @if ($service->exists)
        <x-admin.banner :model="$service" />
    @endif
    <x-admin.field name="description" label="Description" :value="$service->description" type="textarea" />
    <x-admin.field name="missions" label="Missions" :value="$service->missions" type="textarea" />
    @if ($service->exists)
        @can('admin')
            <x-admin.field name="chief_id" label="Chef de service (à ajouter d’abord dans l’onglet Personnel)" :value="$service->chief_id" type="select" :options="$staff" />
        @endcan
    @endif
    <x-admin.field name="location" label="Localisation (bâtiment, étage)" :value="$service->location" />
    <x-admin.field name="email" label="Adresse e-mail" type="email" :value="$service->email" />
    <x-admin.field name="consultation_hours" label="Horaires de consultation" :value="$service->consultation_hours" />
    <x-admin.field name="beds" label="Nombre de lits" type="number" min="0" :value="$service->beds" />
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        @can('admin')
            <x-admin.field name="name_ar" label="Nom" dir="rtl" lang="ar" :value="$service->name_ar" />
        @endcan
        <x-admin.field name="description_ar" label="Description" dir="rtl" lang="ar" :value="$service->description_ar" type="textarea" />
        <x-admin.field name="missions_ar" label="Missions" dir="rtl" lang="ar" :value="$service->missions_ar" type="textarea" />
        <x-admin.field name="location_ar" label="Localisation" dir="rtl" lang="ar" :value="$service->location_ar" />
        <x-admin.field name="consultation_hours_ar" label="Horaires de consultation" dir="rtl" lang="ar" :value="$service->consultation_hours_ar" />
    </fieldset>
</x-admin.form>
@endsection

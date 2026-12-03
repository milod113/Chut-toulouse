@extends('layouts.admin')
@section('title', 'Service')

@section('content')
<x-admin.form resource="services" :model="$service" title="service">
    @if ($service->exists)
        <x-slot:tabs><x-admin.service-tabs :service="$service" /></x-slot:tabs>
    @endif
    <x-admin.field name="name" label="Nom" :value="$service->name" required />
    <x-admin.field name="category" label="Pôle" :value="$service->category" />
    <x-admin.field name="phone" label="Téléphone" :value="$service->phone" />
    <x-admin.field name="establishment_id" label="Établissement" :value="$service->establishment_id" type="select" :options="$establishments" />
    <x-admin.field name="description" label="Description" :value="$service->description" type="textarea" />
    <x-admin.field name="missions" label="Missions" :value="$service->missions" type="textarea" />
    @if ($service->exists)
        <x-admin.field name="chief_id" label="Chef de service (à ajouter d’abord dans l’onglet Personnel)" :value="$service->chief_id" type="select" :options="$staff" />
    @endif
    <x-admin.field name="location" label="Localisation (bâtiment, étage)" :value="$service->location" />
    <x-admin.field name="email" label="Adresse e-mail" type="email" :value="$service->email" />
    <x-admin.field name="consultation_hours" label="Horaires de consultation" :value="$service->consultation_hours" />
    <x-admin.field name="beds" label="Nombre de lits" type="number" min="0" :value="$service->beds" />
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        <x-admin.field name="name_ar" label="Nom" dir="rtl" lang="ar" :value="$service->name_ar" />
        <x-admin.field name="category_ar" label="Pôle" dir="rtl" lang="ar" :value="$service->category_ar" />
        <x-admin.field name="description_ar" label="Description" dir="rtl" lang="ar" :value="$service->description_ar" type="textarea" />
        <x-admin.field name="missions_ar" label="Missions" dir="rtl" lang="ar" :value="$service->missions_ar" type="textarea" />
        <x-admin.field name="location_ar" label="Localisation" dir="rtl" lang="ar" :value="$service->location_ar" />
        <x-admin.field name="consultation_hours_ar" label="Horaires de consultation" dir="rtl" lang="ar" :value="$service->consultation_hours_ar" />
    </fieldset>
</x-admin.form>
@endsection

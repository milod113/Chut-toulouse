@extends('layouts.admin')
@section('title', 'Direction')

@section('content')
@cannot('admin')
    <p class="admin-status">Vos modifications sont publiées après validation par l’administrateur. <a href="{{ route('admin.changes.index') }}">Voir mes demandes</a></p>
@endcannot
<x-admin.form resource="directions" :model="$direction" title="direction">
    @if ($direction->exists)
        <x-slot:tabs><x-admin.direction-tabs :direction="$direction" /></x-slot:tabs>
    @endif
    @can('admin')
        <x-admin.field name="name" label="Nom" :value="$direction->name" required />
    @endcan
    @can('admin')
        <x-admin.field name="sort_order" label="Ordre d’affichage" :value="$direction->sort_order" type="number" min="0" required />
    @endcan
    @if ($direction->exists)
        @can('admin')
            <x-admin.field name="director_id" label="Directeur (à ajouter d’abord dans l’onglet Équipe)" :value="$direction->director_id" type="select" :options="$members" />
        @endcan
    @endif
    <x-admin.field name="description" label="Mot du directeur et présentation" :value="$direction->description" type="textarea" rows="7" />
    <x-admin.field name="missions" label="Missions (une par ligne)" :value="$direction->missions" type="textarea" />
    <x-admin.field name="location" label="Localisation (bâtiment, bureau)" :value="$direction->location" />
    <x-admin.field name="phone" label="Téléphone" :value="$direction->phone" />
    <x-admin.field name="email" label="Adresse e-mail" :value="$direction->email" type="email" />
    <x-admin.field name="reception_hours" label="Horaires de réception" :value="$direction->reception_hours" />
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        @can('admin')
        <x-admin.field name="name_ar" label="Nom" :value="$direction->name_ar" dir="rtl" lang="ar" />
    @endcan
        <x-admin.field name="description_ar" label="Mot du directeur et présentation" :value="$direction->description_ar" dir="rtl" lang="ar" type="textarea" rows="7" />
        <x-admin.field name="missions_ar" label="Missions" :value="$direction->missions_ar" dir="rtl" lang="ar" type="textarea" />
        <x-admin.field name="location_ar" label="Localisation" :value="$direction->location_ar" dir="rtl" lang="ar" />
        <x-admin.field name="reception_hours_ar" label="Horaires de réception" :value="$direction->reception_hours_ar" dir="rtl" lang="ar" />
    </fieldset>
</x-admin.form>
@endsection

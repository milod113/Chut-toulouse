@extends('layouts.admin')
@section('title', 'Professionnel')

@section('content')
<x-admin.form resource="practitioners" :model="$practitioner" title="professionnel">
    <x-admin.field name="title" label="Titre (Pr, Dr)" :value="$practitioner->title" />
    <x-admin.field name="first_name" label="Prénom" :value="$practitioner->first_name" required />
    <x-admin.field name="last_name" label="Nom" :value="$practitioner->last_name" required />
    <x-admin.field name="specialty" label="Spécialité" :value="$practitioner->specialty" />
    <x-admin.field name="service_id" label="Service" :value="$practitioner->service_id" type="select" :options="$services" />
    <x-admin.field name="role" label="Fonction ou grade" :value="$practitioner->role" />
    <x-admin.field name="role_ar" label="Fonction ou grade en arabe" dir="rtl" lang="ar" :value="$practitioner->role_ar" />
    <label class="admin-check">
        <input type="checkbox" name="is_visible" value="1" @checked(old('_token') ? old('is_visible') : $practitioner->is_visible)>
        Afficher sur le site public (la personne a donné son accord)
    </label>
</x-admin.form>
@endsection

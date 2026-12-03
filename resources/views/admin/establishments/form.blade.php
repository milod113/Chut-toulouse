@extends('layouts.admin')
@section('title', 'Établissement')

@section('content')
<x-admin.form resource="establishments" :model="$establishment" title="établissement">
    <x-admin.field name="name" label="Nom" :value="$establishment->name" required />
    <x-admin.field name="address" label="Adresse" :value="$establishment->address" />
    <x-admin.field name="phone" label="Téléphone" :value="$establishment->phone" />
    <x-admin.field name="description" label="Description" :value="$establishment->description" type="textarea" />
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        <x-admin.field name="name_ar" label="Nom" dir="rtl" lang="ar" :value="$establishment->name_ar" />
        <x-admin.field name="address_ar" label="Adresse" dir="rtl" lang="ar" :value="$establishment->address_ar" />
        <x-admin.field name="description_ar" label="Description" dir="rtl" lang="ar" :value="$establishment->description_ar" type="textarea" />
    </fieldset>
</x-admin.form>
@endsection

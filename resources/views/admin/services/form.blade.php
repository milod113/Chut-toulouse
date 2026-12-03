@extends('layouts.admin')
@section('title', 'Service')

@section('content')
<x-admin.form resource="services" :model="$service" title="service">
    <x-admin.field name="name" label="Nom" :value="$service->name" required />
    <x-admin.field name="category" label="Pôle" :value="$service->category" />
    <x-admin.field name="phone" label="Téléphone" :value="$service->phone" />
    <x-admin.field name="establishment_id" label="Établissement" :value="$service->establishment_id" type="select" :options="$establishments" />
    <x-admin.field name="description" label="Description" :value="$service->description" type="textarea" />
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        <x-admin.field name="name_ar" label="Nom" dir="rtl" lang="ar" :value="$service->name_ar" />
        <x-admin.field name="category_ar" label="Pôle" dir="rtl" lang="ar" :value="$service->category_ar" />
        <x-admin.field name="description_ar" label="Description" dir="rtl" lang="ar" :value="$service->description_ar" type="textarea" />
    </fieldset>
</x-admin.form>
@endsection

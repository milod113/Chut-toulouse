@extends('layouts.admin')
@section('title', 'Valeur')

@section('content')
<x-admin.form resource="core-values" :model="$value" title="valeur">
    <x-admin.field name="name" label="Nom de la valeur" :value="$value->name" required />
    <x-admin.field name="behaviours" label="Gestes concrets, un par ligne" type="textarea" rows="6" :value="$value->behaviours" required />
    <x-admin.field name="icon" label="Icône" type="select" :options="\App\Models\QuickLink::ICONS" :value="$value->icon" required />
    <x-admin.field name="sort_order" label="Position (le plus petit nombre en premier)" type="number" min="0" :value="$value->sort_order" required />
    <label class="admin-check">
        <input type="checkbox" name="is_visible" value="1" @checked(old('_token') ? old('is_visible') : $value->is_visible)>
        Afficher cette valeur sur le site
    </label>
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        <x-admin.field name="name_ar" label="Nom de la valeur" dir="rtl" lang="ar" :value="$value->name_ar" />
        <x-admin.field name="behaviours_ar" label="Gestes concrets, un par ligne" dir="rtl" lang="ar" type="textarea" rows="6" :value="$value->behaviours_ar" />
    </fieldset>
</x-admin.form>
@endsection

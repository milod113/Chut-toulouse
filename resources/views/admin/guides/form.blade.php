@extends('layouts.admin')
@section('title', 'Guide patient')

@section('content')
<x-admin.form resource="guides" :model="$guide" title="guide patient">
    <x-admin.field name="title" label="Titre du guide" :value="$guide->title" required />
    <x-admin.field name="service_id" label="Service concerné (laisser « — » si le guide concerne tout l’hôpital)" type="select" :options="$services" :value="$guide->service_id" />
    <x-admin.field name="type" label="Type" type="select" :options="$types" :value="$guide->type" required />
    <x-admin.field name="description" label="À quoi sert ce guide (facultatif)" type="textarea" :value="$guide->description" />
    <x-admin.field name="file" label="Fichier PDF en français (10 Mo maximum)" type="file" accept="application/pdf" />
    @if ($guide->file)<p class="admin-help"><a href="{{ asset('storage/'.$guide->file) }}" target="_blank" rel="noopener">Voir le fichier français actuel</a></p>@endif
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative)</legend>
        <x-admin.field name="title_ar" label="Titre" dir="rtl" lang="ar" :value="$guide->title_ar" />
        <x-admin.field name="description_ar" label="Description" dir="rtl" lang="ar" type="textarea" :value="$guide->description_ar" />
        <x-admin.field name="file_ar" label="Fichier PDF en arabe (10 Mo maximum)" type="file" accept="application/pdf" />
        @if ($guide->file_ar)<p class="admin-help"><a href="{{ asset('storage/'.$guide->file_ar) }}" target="_blank" rel="noopener">Voir le fichier arabe actuel</a></p>@endif
    </fieldset>
    <p class="admin-help">Vérifiez que le document ne contient aucune information sur un patient réel.</p>
</x-admin.form>
@endsection

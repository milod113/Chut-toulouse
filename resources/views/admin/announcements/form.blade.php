@extends('layouts.admin')
@section('title', 'Annonce')

@section('content')
<x-admin.form resource="announcements" :model="$announcement" title="annonce">
    <x-admin.field name="message" label="Message (255 caractères maximum)" :value="$announcement->message" required maxlength="255" />
    <x-admin.field name="message_ar" label="Message en arabe" dir="rtl" lang="ar" :value="$announcement->message_ar" maxlength="255" />
    <x-admin.field name="level" label="Importance" type="select" :options="array_combine(\App\Models\Announcement::LEVELS, \App\Models\Announcement::LEVELS)" :value="$announcement->level" required />
    <x-admin.field name="url" label="Lien « En savoir plus » (facultatif, ex. /pages/visites-et-horaires)" :value="$announcement->url" />
    <x-admin.field name="starts_on" label="Afficher à partir du (facultatif)" type="date" :value="$announcement->starts_on?->format('Y-m-d')" />
    <x-admin.field name="ends_on" label="Jusqu’au inclus (facultatif)" type="date" :value="$announcement->ends_on?->format('Y-m-d')" />
    <label class="admin-check">
        <input type="checkbox" name="is_active" value="1" @checked(old('_token') ? old('is_active') : $announcement->is_active)>
        Annonce active
    </label>
</x-admin.form>
@endsection

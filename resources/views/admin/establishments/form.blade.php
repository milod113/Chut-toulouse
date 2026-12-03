@extends('layouts.admin')
@section('title', 'Établissement')

@section('content')
<x-admin.form resource="establishments" :model="$establishment" title="établissement">
    <x-admin.field name="name" label="Nom" :value="$establishment->name" required />
    <x-admin.field name="address" label="Adresse" :value="$establishment->address" />
    <x-admin.field name="phone" label="Téléphone" :value="$establishment->phone" />
    <x-admin.field name="description" label="Description" :value="$establishment->description" type="textarea" />
    <x-admin.banner :model="$establishment" />
    <fieldset class="admin-arabic">
        <legend>Galerie photos</legend>
        @if ($establishment->photos->isNotEmpty())
            <ul class="admin-gallery">
                @foreach ($establishment->photos as $photo)
                    <li>
                        <img src="{{ asset('storage/'.$photo->image) }}" alt="">
                        <label class="admin-check"><input type="checkbox" name="remove_photos[]" value="{{ $photo->id }}"> Supprimer</label>
                    </li>
                @endforeach
            </ul>
        @endif
        <label>
            Ajouter des photos (20 maximum, 8 Mo chacune)
            <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
            @error('photos')<span class="admin-error">{{ $message }}</span>@enderror
            @error('photos.*')<span class="admin-error">{{ $message }}</span>@enderror
        </label>
    </fieldset>
    <fieldset class="admin-arabic">
        <legend>Version arabe (facultative : le français s’affiche si un champ est vide)</legend>
        <x-admin.field name="name_ar" label="Nom" dir="rtl" lang="ar" :value="$establishment->name_ar" />
        <x-admin.field name="address_ar" label="Adresse" dir="rtl" lang="ar" :value="$establishment->address_ar" />
        <x-admin.field name="description_ar" label="Description" dir="rtl" lang="ar" :value="$establishment->description_ar" type="textarea" />
    </fieldset>
</x-admin.form>
@endsection
